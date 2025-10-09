<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { User, Booking, Subscription } from '@/Types';

interface Props {
  children: User[];
  upcomingBookings: Booking[];
  subscriptions: Subscription[];
}

defineProps<Props>();

const formatDate = (date: string) => {
  return new Date(date).toLocaleDateString('en-US', {
    month: 'long',
    day: 'numeric',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });
};
</script>

<template>
  <AppLayout>
    <Head title="Parent Dashboard" />

    <div class="dashboard">
      <h1>👋 Welcome Back!</h1>
      <p class="subtitle">Here's what's happening with your children's learning</p>

      <!-- Stats Cards -->
      <div class="grid grid-cols-3">
        <div class="card stat-card">
          <div class="stat-icon">👶</div>
          <div class="stat-content">
            <div class="stat-value">{{ children.length }}</div>
            <div class="stat-label">Children</div>
          </div>
        </div>

        <div class="card stat-card">
          <div class="stat-icon">📚</div>
          <div class="stat-content">
            <div class="stat-value">{{ upcomingBookings.length }}</div>
            <div class="stat-label">Upcoming Lessons</div>
          </div>
        </div>

        <div class="card stat-card">
          <div class="stat-icon">✅</div>
          <div class="stat-content">
            <div class="stat-value">
              {{ subscriptions.filter(s => s.status === 'active').length }}
            </div>
            <div class="stat-label">Active Plans</div>
          </div>
        </div>
      </div>

      <!-- Children List -->
      <div class="section">
        <div class="section-header">
          <h2>Your Children</h2>
          <Link href="/children/add" class="btn btn-primary">
            + Add Child
          </Link>
        </div>

        <div class="grid grid-cols-2">
          <div v-for="child in children" :key="child.id" class="card">
            <div class="flex justify-between items-center">
              <div>
                <h3>{{ child.name }}</h3>
                <p class="text-muted">Grade {{ child.grade_level }}</p>
              </div>
              <Link :href="`/children/${child.id}`" class="btn btn-sm btn-outline">
                View Profile
              </Link>
            </div>

            <!-- Child's subscription -->
            <div v-if="subscriptions.find(s => s.student.id === child.id)" class="mt-4">
              <div class="subscription-info">
                <span class="badge badge-success">
                  {{ subscriptions.find(s => s.student.id === child.id)?.plan }}
                </span>
                <span class="text-sm">
                  {{ subscriptions.find(s => s.student.id === child.id)?.lessons_used }} /
                  {{ subscriptions.find(s => s.student.id === child.id)?.lessons_per_month }} lessons used
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Upcoming Lessons -->
      <div class="section">
        <div class="section-header">
          <h2>Upcoming Lessons</h2>
          <Link href="/lessons" class="btn btn-secondary">
            Book New Lesson
          </Link>
        </div>

        <div v-if="upcomingBookings.length > 0" class="bookings-list">
          <div v-for="booking in upcomingBookings" :key="booking.id" class="card booking-card">
            <div class="flex justify-between">
              <div>
                <h3>{{ booking.lesson.title }}</h3>
                <p class="text-muted">
                  👨‍🏫 {{ booking.lesson.teacher.name }}
                </p>
                <p class="text-muted">
                  👶 {{ booking.student.name }}
                </p>
                <p class="lesson-time">
                  📅 {{ formatDate(booking.lesson.scheduled_at) }}
                </p>
              </div>
              <div class="booking-actions">
                <span class="badge badge-success">{{ booking.status }}</span>
                <Link :href="`/bookings/${booking.id}`" class="btn btn-sm btn-primary">
                  View Details
                </Link>
              </div>
            </div>
          </div>
        </div>
        <div v-else class="empty-state">
          <p>No upcoming lessons</p>
          <Link href="/lessons" class="btn btn-primary">
            Browse Lessons
          </Link>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<style scoped lang="scss">
.dashboard {
  h1 {
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
  }

  .subtitle {
    color: #6b7280;
    font-size: 1.125rem;
    margin-bottom: 2rem;
  }
}

.stat-card {
  display: flex;
  align-items: center;
  gap: 1rem;

  .stat-icon {
    font-size: 3rem;
  }

  .stat-content {
    .stat-value {
      font-size: 2rem;
      font-weight: 700;
      color: #4f46e5;
    }

    .stat-label {
      color: #6b7280;
      font-size: 0.875rem;
    }
  }
}

.section {
  margin-top: 3rem;

  &-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;

    h2 {
      margin: 0;
    }
  }
}

.text-muted {
  color: #6b7280;
  font-size: 0.875rem;
}

.subscription-info {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding-top: 1rem;
  border-top: 1px solid #e5e7eb;

  .text-sm {
    font-size: 0.875rem;
    color: #6b7280;
  }
}

.bookings-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.booking-card {
  .lesson-time {
    margin-top: 0.5rem;
    font-weight: 600;
    color: #4f46e5;
  }

  .booking-actions {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    align-items: flex-end;
  }
}

.empty-state {
  text-align: center;
  padding: 3rem;
  color: #6b7280;

  p {
    margin-bottom: 1rem;
    font-size: 1.125rem;
  }
}
</style>