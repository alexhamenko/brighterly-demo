<script setup lang="ts">
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Lesson, User } from '@/Types';
import { formatDate, formatPrice } from '@/Utils/date';

interface Props {
  lesson: Lesson;
  canBook: boolean;
  userChildren: Array<{
    id: number;
    name: string;
    grade_level: number;
    can_book: boolean;
    subscription: any;
  }>;
}

const props = defineProps<Props>();

const showBookingModal = ref(false);
const selectedChildId = ref<number | null>(null);
const booking = ref(false);

const openBookingModal = () => {
  showBookingModal.value = true;
};

const closeBookingModal = () => {
  showBookingModal.value = false;
  selectedChildId.value = null;
};

const bookLesson = () => {
  if (!selectedChildId.value) return;

  booking.value = true;

  router.post('/bookings', {
    lesson_id: props.lesson.id,
    student_id: selectedChildId.value,
  }, {
    onSuccess: () => {
      closeBookingModal();
    },
    onError: () => {
      booking.value = false;
    },
    onFinish: () => {
      booking.value = false;
    },
  });
};

const getStatusBadgeClass = (status: string) => {
  const classes: Record<string, string> = {
    scheduled: 'badge-primary',
    ongoing: 'badge-warning',
    completed: 'badge-success',
    cancelled: 'badge-danger',
  };
  return classes[status] || 'badge-primary';
};
</script>

<template>
  <AppLayout>
    <Head :title="lesson.title" />

    <div class="lesson-detail">
      <!-- Breadcrumb -->
      <div class="breadcrumb">
        <Link href="/lessons" class="breadcrumb-link">Lessons</Link>
        <span class="breadcrumb-separator">/</span>
        <span>{{ lesson.title }}</span>
      </div>

      <div class="lesson-content">
        <!-- Main Content -->
        <div class="lesson-main">
          <div class="card">
            <div class="lesson-header">
              <div>
                <h1>{{ lesson.title }}</h1>
                <div class="lesson-meta">
                  <span class="badge" :class="getStatusBadgeClass(lesson.status)">
                    {{ lesson.status }}
                  </span>
                  <span class="meta-item">
                    <span class="meta-icon">📚</span>
                    {{ lesson.subject }}
                  </span>
                  <span class="meta-item">
                    <span class="meta-icon">🎓</span>
                    Grade {{ lesson.grade_level }}
                  </span>
                </div>
              </div>
              <div class="lesson-price">
                {{ formatPrice(lesson.price) }}
                <span class="price-label">per lesson</span>
              </div>
            </div>

            <div class="lesson-body">
              <h3>About This Lesson</h3>
              <p class="lesson-description">{{ lesson.description }}</p>

              <div class="lesson-details">
                <div class="detail-row">
                  <span class="detail-icon">👨‍🏫</span>
                  <div>
                    <strong>Teacher</strong>
                    <p>{{ lesson.teacher.name }}</p>
                    <p v-if="lesson.teacher.bio" class="teacher-bio">
                      {{ lesson.teacher.bio }}
                    </p>
                  </div>
                </div>

                <div class="detail-row">
                  <span class="detail-icon">📅</span>
                  <div>
                    <strong>Scheduled Date</strong>
                    <p>{{ formatDate(lesson.scheduled_at) }}</p>
                  </div>
                </div>

                <div class="detail-row">
                  <span class="detail-icon">⏱️</span>
                  <div>
                    <strong>Duration</strong>
                    <p>{{ lesson.duration }} minutes</p>
                  </div>
                </div>

                <div class="detail-row">
                  <span class="detail-icon">👥</span>
                  <div>
                    <strong>Class Size</strong>
                    <p>
                      {{ lesson.bookings_count }} / {{ lesson.max_students }} students enrolled
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="lesson-sidebar">
          <div class="card booking-card">
            <h3>Book This Lesson</h3>

            <div v-if="lesson.is_available" class="availability-status success">
              <span class="status-icon">✓</span>
              <span>{{ lesson.max_students - lesson.bookings_count }} spots available</span>
            </div>
            <div v-else class="availability-status danger">
              <span class="status-icon">✕</span>
              <span>Fully booked</span>
            </div>

            <div class="booking-info">
              <div class="info-row">
                <span>Price</span>
                <strong>{{ formatPrice(lesson.price) }}</strong>
              </div>
              <div class="info-row">
                <span>Duration</span>
                <strong>{{ lesson.duration }} min</strong>
              </div>
            </div>

            <button
                v-if="canBook"
                @click="openBookingModal"
                class="btn btn-primary btn-block btn-lg"
                :disabled="!lesson.is_available"
            >
              Book Now
            </button>

            <div v-else-if="!$page.props.auth.user" class="auth-prompt">
              <p>Please sign in to book this lesson</p>
              <Link href="/login" class="btn btn-outline btn-block">
                Sign In
              </Link>
            </div>

            <div v-else class="booking-unavailable">
              <p>You need an active subscription to book lessons</p>
              <Link href="/subscriptions" class="btn btn-secondary btn-block">
                View Plans
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Booking Modal -->
    <div v-if="showBookingModal" class="modal-overlay" @click.self="closeBookingModal">
      <div class="modal">
        <div class="modal-header">
          <h2>Book Lesson</h2>
          <button @click="closeBookingModal" class="modal-close">×</button>
        </div>

        <div class="modal-body">
          <h3>{{ lesson.title }}</h3>
          <p class="modal-subtitle">{{ formatDate(lesson.scheduled_at) }}</p>

          <div class="form-group">
            <label>Select Child</label>
            <div class="children-list">
              <label
                  v-for="child in userChildren"
                  :key="child.id"
                  class="child-option"
                  :class="{
                  disabled: !child.can_book,
                  selected: selectedChildId === child.id
                }"
              >
                <input
                    type="radio"
                    :value="child.id"
                    v-model="selectedChildId"
                    :disabled="!child.can_book"
                />
                <div class="child-info">
                  <strong>{{ child.name }}</strong>
                  <span class="child-grade">Grade {{ child.grade_level }}</span>
                  <span v-if="!child.can_book" class="child-warning">
                    No lessons available in subscription
                  </span>
                  <span v-else class="child-available">
                    {{ child.subscription.lessons_per_month - child.subscription.lessons_used }}
                    lessons remaining
                  </span>
                </div>
              </label>
            </div>
          </div>

          <div class="modal-footer">
            <button @click="closeBookingModal" class="btn btn-outline">
              Cancel
            </button>
            <button
                @click="bookLesson"
                class="btn btn-primary"
                :disabled="!selectedChildId || booking"
            >
              {{ booking ? 'Booking...' : 'Confirm Booking' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<style scoped lang="scss">
.lesson-detail {
  max-width: 1200px;
  margin: 0 auto;
}

.breadcrumb {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin-bottom: 2rem;
  font-size: 0.875rem;
  color: #6b7280;

  &-link {
    color: #4f46e5;
    text-decoration: none;

    &:hover {
      text-decoration: underline;
    }
  }

  &-separator {
    color: #d1d5db;
  }
}

.lesson-content {
  display: grid;
  grid-template-columns: 1fr 400px;
  gap: 2rem;

  @media (max-width: 1024px) {
    grid-template-columns: 1fr;
  }
}

.lesson-header {
  display: flex;
  justify-content: space-between;
  align-items: start;
  margin-bottom: 2rem;
  padding-bottom: 2rem;
  border-bottom: 1px solid #e5e7eb;

  h1 {
    font-size: 2rem;
    margin-bottom: 1rem;
  }

  .lesson-meta {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
  }

  .meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    color: #6b7280;
  }

  .lesson-price {
    text-align: right;
    font-size: 2rem;
    font-weight: 700;
    color: #4f46e5;

    .price-label {
      display: block;
      font-size: 0.875rem;
      font-weight: 400;
      color: #6b7280;
      margin-top: 0.25rem;
    }
  }
}

.lesson-description {
  font-size: 1.125rem;
  line-height: 1.75;
  color: #4b5563;
  margin-bottom: 2rem;
}

.lesson-details {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;

  .detail-row {
    display: flex;
    gap: 1rem;
    align-items: start;

    .detail-icon {
      font-size: 2rem;
    }

    strong {
      display: block;
      margin-bottom: 0.25rem;
      color: #1f2937;
    }

    p {
      margin: 0;
      color: #6b7280;
    }

    .teacher-bio {
      margin-top: 0.5rem;
      font-style: italic;
    }
  }
}

.booking-card {
  position: sticky;
  top: 2rem;

  h3 {
    margin-bottom: 1rem;
  }
}

.availability-status {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem;
  border-radius: 0.5rem;
  margin-bottom: 1.5rem;
  font-weight: 600;

  &.success {
    background: #d1fae5;
    color: #065f46;
  }

  &.danger {
    background: #fee2e2;
    color: #991b1b;
  }

  .status-icon {
    font-size: 1.25rem;
  }
}

.booking-info {
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  padding: 1rem;
  margin-bottom: 1.5rem;

  .info-row {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;

    &:not(:last-child) {
      border-bottom: 1px solid #e5e7eb;
    }
  }
}

.auth-prompt,
.booking-unavailable {
  text-align: center;

  p {
    margin-bottom: 1rem;
    color: #6b7280;
  }
}

// Modal styles
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.modal {
  background: white;
  border-radius: 0.5rem;
  max-width: 500px;
  width: 90%;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 20px 25px rgba(0, 0, 0, 0.15);

  &-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    border-bottom: 1px solid #e5e7eb;

    h2 {
      margin: 0;
    }

    .modal-close {
      background: none;
      border: none;
      font-size: 2rem;
      cursor: pointer;
      color: #6b7280;
      line-height: 1;
      padding: 0;
      width: 2rem;
      height: 2rem;

      &:hover {
        color: #1f2937;
      }
    }
  }

  &-body {
    padding: 1.5rem;

    h3 {
      margin-bottom: 0.5rem;
    }

    .modal-subtitle {
      color: #6b7280;
      margin-bottom: 2rem;
    }
  }

  &-footer {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    padding-top: 1.5rem;
    border-top: 1px solid #e5e7eb;
  }
}

.children-list {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;

  .child-option {
    display: flex;
    gap: 1rem;
    padding: 1rem;
    border: 2px solid #e5e7eb;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: all 0.3s;

    &:hover:not(.disabled) {
      border-color: #4f46e5;
      background: #f5f3ff;
    }

    &.selected {
      border-color: #4f46e5;
      background: #f5f3ff;
    }

    &.disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }

    input[type="radio"] {
      margin-top: 0.25rem;
    }

    .child-info {
      flex: 1;

      strong {
        display: block;
        margin-bottom: 0.25rem;
      }

      .child-grade {
        display: block;
        font-size: 0.875rem;
        color: #6b7280;
        margin-bottom: 0.25rem;
      }

      .child-warning {
        display: block;
        font-size: 0.875rem;
        color: #dc2626;
      }

      .child-available {
        display: block;
        font-size: 0.875rem;
        color: #059669;
      }
    }
  }
}
</style>