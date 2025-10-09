<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { Lesson } from '@/Types';
import { formatDate, formatPrice } from '@/Utils/date';

interface Props {
  lesson: Lesson;
  showTeacher?: boolean;
}

withDefaults(defineProps<Props>(), {
  showTeacher: true,
});

const getSubjectIcon = (subject: string) => {
  const icons: Record<string, string> = {
    math: '🔢',
    algebra: '📐',
    geometry: '📏',
    calculus: '∫',
  };
  return icons[subject] || '📚';
};
</script>

<template>
  <div class="lesson-card">
    <div class="lesson-header">
      <div class="lesson-title-area">
        <div class="subject-icon">{{ getSubjectIcon(lesson.subject) }}</div>
        <div>
          <h3 class="lesson-title">{{ lesson.title }}</h3>
          <p class="lesson-subject">{{ lesson.subject }}</p>
        </div>
      </div>
      <div class="lesson-price">{{ formatPrice(lesson.price) }}</div>
    </div>

    <div class="lesson-body">
      <p class="lesson-description">{{ lesson.description }}</p>

      <div class="lesson-meta">
        <div v-if="showTeacher" class="meta-item">
          <span class="meta-icon">👨‍🏫</span>
          <span>{{ lesson.teacher.name }}</span>
        </div>
        <div class="meta-item">
          <span class="meta-icon">📅</span>
          <span>{{ formatDate(lesson.scheduled_at, 'short') }}</span>
        </div>
        <div class="meta-item">
          <span class="meta-icon">⏱️</span>
          <span>{{ lesson.duration }} min</span>
        </div>
        <div class="meta-item">
          <span class="meta-icon">🎓</span>
          <span>Grade {{ lesson.grade_level }}</span>
        </div>
      </div>

      <div class="lesson-footer">
        <div class="availability">
          <span
              v-if="lesson.is_available"
              class="badge badge-success"
          >
            {{ lesson.max_students - lesson.bookings_count }} spots left
          </span>
          <span v-else class="badge badge-danger">
            Fully Booked
          </span>
        </div>

        <Link
            :href="`/lessons/${lesson.id}`"
            class="btn btn-primary btn-sm"
        >
          View Details
        </Link>
      </div>
    </div>
  </div>
</template>

<style scoped lang="scss">
.lesson-card {
  background: white;
  border-radius: 0.5rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  overflow: hidden;
  transition: all 0.3s;

  &:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
  }
}

.lesson-header {
  display: flex;
  justify-content: space-between;
  align-items: start;
  padding: 1.5rem;
  border-bottom: 1px solid #e5e7eb;

  .lesson-title-area {
    display: flex;
    gap: 1rem;
    align-items: start;
  }

  .subject-icon {
    font-size: 2rem;
    width: 3rem;
    height: 3rem;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f5f3ff;
    border-radius: 0.5rem;
  }

  .lesson-title {
    font-size: 1.25rem;
    font-weight: 600;
    margin: 0 0 0.25rem 0;
  }

  .lesson-subject {
    text-transform: capitalize;
    color: #6b7280;
    font-size: 0.875rem;
    margin: 0;
  }

  .lesson-price {
    font-size: 1.5rem;
    font-weight: 700;
    color: #4f46e5;
  }
}

.lesson-body {
  padding: 1.5rem;
}

.lesson-description {
  color: #6b7280;
  margin-bottom: 1rem;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.lesson-meta {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 0.75rem;
  margin-bottom: 1rem;

  .meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    color: #4b5563;

    .meta-icon {
      font-size: 1.125rem;
    }
  }
}

.lesson-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
</style>