<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import type { Booking } from '@/Types';
import { formatDate, isUpcoming } from '@/Utils/date';

interface Props {
  booking: Booking;
}

const props = defineProps<Props>();
const emit = defineEmits<{
  cancel: [bookingId: number];
}>();

const statusConfig = computed(() => {
  const configs: Record<string, { class: string; label: string }> = {
    pending: { class: 'badge-warning', label: 'Pending' },
    confirmed: { class: 'badge-success', label: 'Confirmed' },
    cancelled: { class: 'badge-danger', label: 'Cancelled' },
    completed: { class: 'badge-primary', label: 'Completed' },
  };
  return configs[props.booking.status] || configs.pending;
});

const canCancel = computed(() => {
  return props.booking.status === 'confirmed' &&
      isUpcoming(props.booking.lesson.scheduled_at);
});

const handleCancel = () => {
  emit('cancel', props.booking.id);
};
</script>

<template>
  <div class="booking-card">
    <div class="booking-header">
      <div class="booking-title-area">
        <h3>{{ booking.lesson.title }}</h3>
        <span class="badge" :class="statusConfig.class">
          {{ statusConfig.label }}
        </span>
      </div>
      <div class="booking-actions">
        <Link
            :href="`/lessons/${booking.lesson.id}`"
            class="btn btn-sm btn-outline"
        >
          View Lesson
        </Link>
        <button
            v-if="canCancel"
            @click="handleCancel"
            class="btn btn-sm btn-danger"
        >
          Cancel
        </button>
      </div>
    </div>

    <div class="booking-body">
      <div class="booking-info">
        <div class="info-item">
          <span class="info-icon">👨‍🏫</span>
          <div>
            <span class="info-label">Teacher</span>
            <span class="info-value">{{ booking.lesson.teacher.name }}</span>
          </div>
        </div>

        <div class="info-item">
          <span class="info-icon">👶</span>
          <div>
            <span class="info-label">Student</span>
            <span class="info-value">{{ booking.student.name }}</span>
          </div>
        </div>

        <div class="info-item">
          <span class="info-icon">📅</span>
          <div>
            <span class="info-label">Date & Time</span>
            <span class="info-value">{{ formatDate(booking.lesson.scheduled_at) }}</span>
          </div>
        </div>

        <div class="info-item">
          <span class="info-icon">⏱️</span>
          <div>
            <span class="info-label">Duration</span>
            <span class="info-value">{{ booking.lesson.duration }} minutes</span>
          </div>
        </div>
      </div>

      <div v-if="booking.lesson.meeting_link && booking.status === 'confirmed'" class="meeting-link">
        <a
            :href="booking.lesson.meeting_link"
            target="_blank"
            class="btn btn-primary btn-block"
        >
          🔗 Join Meeting
        </a>
      </div>

      <div v-if="booking.cancellation_reason" class="cancellation-info">
        <strong>Cancellation reason:</strong>
        <p>{{ booking.cancellation_reason }}</p>
      </div>

      <div v-if="booking.feedback" class="feedback-info">
        <strong>Feedback:</strong>
        <p>{{ booking.feedback }}</p>
        <div v-if="booking.attendance_score" class="rating">
          Rating: {{ '⭐'.repeat(booking.attendance_score) }}
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped lang="scss">
.booking-card {
  background: white;
  border-radius: 0.5rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  overflow: hidden;
  transition: all 0.3s;

  &:hover {
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  }
}

.booking-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid #e5e7eb;

  .booking-title-area {
    display: flex;
    align-items: center;
    gap: 1rem;

    h3 {
      font-size: 1.25rem;
      margin: 0;
    }
  }

  .booking-actions {
    display: flex;
    gap: 0.5rem;
  }

  @media (max-width: 768px) {
    flex-direction: column;
    gap: 1rem;
    align-items: flex-start;

    .booking-actions {
      width: 100%;

      a, button {
        flex: 1;
      }
    }
  }
}

.booking-body {
  padding: 1.5rem;
}

.booking-info {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1.5rem;
  margin-bottom: 1.5rem;

  @media (max-width: 768px) {
    grid-template-columns: 1fr;
  }

  .info-item {
    display: flex;
    gap: 1rem;
    align-items: start;

    .info-icon {
      font-size: 1.5rem;
    }

    .info-label {
      display: block;
      font-size: 0.875rem;
      color: #6b7280;
      margin-bottom: 0.25rem;
    }

    .info-value {
      display: block;
      font-weight: 600;
      color: #1f2937;
    }
  }
}

.meeting-link {
  margin-top: 1rem;
  padding-top: 1rem;
  border-top: 1px solid #e5e7eb;
}

.cancellation-info,
.feedback-info {
  margin-top: 1rem;
  padding: 1rem;
  background: #f9fafb;
  border-radius: 0.5rem;

  strong {
    display: block;
    margin-bottom: 0.5rem;
    color: #1f2937;
  }

  p {
    margin: 0;
    color: #6b7280;
  }

  .rating {
    margin-top: 0.5rem;
    font-size: 1.125rem;
  }
}
</style>