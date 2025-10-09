<script setup lang="ts">
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import Modal from '@/Components/Modal.vue';
import type { Booking } from '@/Types';

interface Props {
  booking: Booking;
  canCancel: boolean;
}

const props = defineProps<Props>();

const showCancelModal = ref(false);
const cancelling = ref(false);
const cancellationReason = ref('');

const formatDate = (date: string) => {
  return new Date(date).toLocaleDateString('en-US', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  });
};

const formatTime = (date: string) => {
  return new Date(date).toLocaleTimeString('en-US', {
    hour: '2-digit',
    minute: '2-digit',
  });
};

const formatPrice = (price: number) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
  }).format(price);
};

const getStatusBadge = (status: string) => {
  const badges = {
    confirmed: { class: 'badge-success', label: 'Confirmed' },
    cancelled: { class: 'badge-danger', label: 'Cancelled' },
    completed: { class: 'badge-info', label: 'Completed' },
    pending: { class: 'badge-warning', label: 'Pending' },
  };
  return badges[status as keyof typeof badges] || { class: '', label: status };
};

const cancelBooking = () => {
  cancelling.value = true;

  router.delete(route('bookings.destroy', props.booking.id), {
    onFinish: () => {
      cancelling.value = false;
      showCancelModal.value = false;
    },
  });
};

const goBack = () => {
  router.visit(route('bookings.index'));
};

const isUpcoming = () => {
  return new Date(props.booking.lesson.scheduled_at) > new Date() && props.booking.status === 'confirmed';
};

const isPast = () => {
  return new Date(props.booking.lesson.scheduled_at) < new Date() || props.booking.status === 'completed';
};
</script>

<template>
  <AuthenticatedLayout>
    <Head :title="`Booking #${booking.id}`" />

    <template #header>
      <div class="flex items-center justify-between">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
          Booking Details
        </h2>
        <SecondaryButton @click="goBack">
          ← Back to Bookings
        </SecondaryButton>
      </div>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
        <!-- Status Banner -->
        <div
          v-if="isUpcoming()"
          class="mb-6 rounded-lg bg-green-50 p-4 border-l-4 border-green-500"
        >
          <div class="flex items-center">
            <div class="shrink-0">
              <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
            </div>
            <div class="ml-3">
              <p class="text-sm font-medium text-green-800">
                Your lesson is confirmed! Don't forget to join at the scheduled time.
              </p>
            </div>
          </div>
        </div>

        <div v-else-if="booking.status === 'cancelled'" class="mb-6 rounded-lg bg-red-50 p-4 border-l-4 border-red-500">
          <div class="flex items-center">
            <div class="shrink-0">
              <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
              </svg>
            </div>
            <div class="ml-3">
              <p class="text-sm font-medium text-red-800">
                This booking has been cancelled.
                <span v-if="booking.cancelled_at"> on {{ formatDate(booking.cancelled_at) }}</span>
              </p>
            </div>
          </div>
        </div>

        <!-- Main Content -->
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
          <!-- Lesson Info -->
          <div class="border-b border-gray-200 bg-gray-50 p-6">
            <div class="flex items-start justify-between">
              <div class="flex-1">
                <div class="flex items-center gap-3 mb-2">
                  <h3 class="text-2xl font-bold text-gray-900">
                    {{ booking.lesson.title }}
                  </h3>
                  <span :class="['badge', getStatusBadge(booking.status).class]">
                    {{ getStatusBadge(booking.status).label }}
                  </span>
                </div>
                <p class="text-sm text-gray-600 uppercase tracking-wide">
                  {{ booking.lesson.subject }} • Grade {{ booking.lesson.grade_level }}
                </p>
              </div>
              <div class="text-right">
                <div class="text-3xl font-bold text-indigo-600">
                  {{ formatPrice(booking.lesson.price) }}
                </div>
              </div>
            </div>
          </div>

          <!-- Details Grid -->
          <div class="p-6">
            <div class="grid gap-6 md:grid-cols-2">
              <!-- Date & Time -->
              <div class="rounded-lg border border-gray-200 p-4">
                <div class="mb-2 flex items-center text-gray-500">
                  <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                  <span class="text-sm font-medium">Date & Time</span>
                </div>
                <p class="text-lg font-semibold text-gray-900">
                  {{ formatDate(booking.lesson.scheduled_at) }}
                </p>
                <p class="text-gray-600">{{ formatTime(booking.lesson.scheduled_at) }}</p>
              </div>

              <!-- Duration -->
              <div class="rounded-lg border border-gray-200 p-4">
                <div class="mb-2 flex items-center text-gray-500">
                  <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  <span class="text-sm font-medium">Duration</span>
                </div>
                <p class="text-lg font-semibold text-gray-900">
                  {{ booking.lesson.duration }} minutes
                </p>
              </div>

              <!-- Teacher -->
              <div class="rounded-lg border border-gray-200 p-4">
                <div class="mb-2 flex items-center text-gray-500">
                  <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                  <span class="text-sm font-medium">Teacher</span>
                </div>
                <p class="text-lg font-semibold text-gray-900">
                  {{ booking.lesson.teacher.name }}
                </p>
              </div>

              <!-- Student -->
              <div class="rounded-lg border border-gray-200 p-4">
                <div class="mb-2 flex items-center text-gray-500">
                  <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                  </svg>
                  <span class="text-sm font-medium">Student</span>
                </div>
                <p class="text-lg font-semibold text-gray-900">
                  {{ booking.student.name }}
                </p>
              </div>
            </div>

            <!-- Meeting Link -->
            <div v-if="booking.lesson.meeting_link && isUpcoming()" class="mt-6 rounded-lg bg-indigo-50 p-4">
              <h4 class="mb-2 font-semibold text-indigo-900">Meeting Link</h4>
              <div class="flex items-center gap-3">
                <a
                  :href="booking.lesson.meeting_link"
                  target="_blank"
                  class="flex-1 truncate text-indigo-600 hover:underline"
                >
                  {{ booking.lesson.meeting_link }}
                </a>
                <a
                  :href="booking.lesson.meeting_link"
                  target="_blank"
                  class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                >
                  Join Lesson
                  <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                  </svg>
                </a>
              </div>
            </div>

            <!-- Description -->
            <div v-if="booking.lesson.description" class="mt-6">
              <h4 class="mb-2 font-semibold text-gray-900">About This Lesson</h4>
              <p class="text-gray-600 leading-relaxed">{{ booking.lesson.description }}</p>
            </div>

            <!-- Cancellation Reason -->
            <div v-if="booking.cancellation_reason" class="mt-6 rounded-lg bg-gray-50 p-4">
              <h4 class="mb-2 font-semibold text-gray-900">Cancellation Reason</h4>
              <p class="text-gray-600">{{ booking.cancellation_reason }}</p>
            </div>

            <!-- Feedback -->
            <div v-if="booking.feedback" class="mt-6 rounded-lg bg-gray-50 p-4">
              <h4 class="mb-2 font-semibold text-gray-900">Feedback</h4>
              <p class="text-gray-600">{{ booking.feedback }}</p>
              <div v-if="booking.attendance_score" class="mt-2">
                <span class="text-sm text-gray-500">Rating: </span>
                <span class="font-semibold text-indigo-600">{{ booking.attendance_score }}/10</span>
              </div>
            </div>
          </div>

          <!-- Actions -->
          <div v-if="canCancel && isUpcoming()" class="border-t border-gray-200 bg-gray-50 px-6 py-4">
            <div class="flex items-center justify-between">
              <p class="text-sm text-gray-600">
                Need to cancel? You can cancel this booking up until the lesson starts.
              </p>
              <DangerButton @click="showCancelModal = true">
                Cancel Booking
              </DangerButton>
            </div>
          </div>

          <!-- Booking Metadata -->
          <div class="border-t border-gray-200 bg-gray-50 px-6 py-4">
            <div class="flex justify-between text-sm text-gray-500">
              <span>Booking ID: #{{ booking.id }}</span>
              <span>Booked on {{ formatDate(booking.created_at) }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Cancel Confirmation Modal -->
    <Modal :show="showCancelModal" @close="showCancelModal = false">
      <div class="p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">
          Cancel Booking
        </h3>
        <p class="text-sm text-gray-600 mb-4">
          Are you sure you want to cancel this booking? A lesson credit will be added back to your subscription.
        </p>

        <div class="flex items-center justify-end gap-3 mt-6">
          <SecondaryButton @click="showCancelModal = false" :disabled="cancelling">
            Keep Booking
          </SecondaryButton>
          <DangerButton @click="cancelBooking" :disabled="cancelling">
            <span v-if="cancelling">Cancelling...</span>
            <span v-else>Yes, Cancel</span>
          </DangerButton>
        </div>
      </div>
    </Modal>
  </AuthenticatedLayout>
</template>

<style scoped>
.badge {
  @apply inline-flex items-center px-3 py-1 rounded-full text-xs font-medium;
}

.badge-success {
  @apply bg-green-100 text-green-800;
}

.badge-danger {
  @apply bg-red-100 text-red-800;
}

.badge-info {
  @apply bg-blue-100 text-blue-800;
}

.badge-warning {
  @apply bg-yellow-100 text-yellow-800;
}
</style>
