<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import BookingCard from '@/Components/BookingCard.vue';
import type { Booking } from '@/Types';

interface Props {
  upcomingLessons: Booking[];
  stats: {
    upcomingLessons: number;
    completedLessons: number;
  };
}

defineProps<Props>();
</script>

<template>
  <AppLayout>
    <Head title="Student Dashboard" />

    <div class="dashboard">
      <h1>🎓 My Learning Dashboard</h1>
      <p class="subtitle">Track your progress and upcoming lessons</p>

      <!-- Stats -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon">📅</div>
          <div class="stat-content">
            <div class="stat-value">{{ stats.upcomingLessons }}</div>
            <div class="stat-label">Upcoming Lessons</div>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">✅</div>
          <div class="stat-content">
            <div class="stat-value">{{ stats.completedLessons }}</div>
            <div class="stat-label">Completed Lessons</div>
          </div>
        </div>
      </div>

      <!-- Upcoming Lessons -->
      <div class="section">
        <h2>📚 My Upcoming Lessons</h2>

        <div v-if="upcomingLessons.length > 0" class="bookings-list">
          <BookingCard
              v-for="booking in upcomingLessons"
              :key="booking.id"
              :booking="booking"
          />
        </div>

        <div v-else class="empty-state">
          <p>No upcoming lessons scheduled</p>
          <p class="empty-hint">Ask your parent to book lessons for you!</p>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<style scoped lang="scss">
.dashboard {
  max-width: 1200px;
  margin: 0 auto;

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

.stats-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1.5rem;
  margin-bottom: 3rem;

  @media (max-width: 640px) {
    grid-template-columns: 1fr;
  }
}

.stat-card {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 2rem;
  background: white;
  border-radius: 0.5rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);

  .stat-icon {
    font-size: 3rem;
  }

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

.section {
  h2 {
    margin-bottom: 1.5rem;
  }
}

.bookings-list {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.empty-state {
  text-align: center;
  padding: 4rem 2rem;
  background: white;
  border-radius: 0.5rem;

  p {
    font-size: 1.125rem;
    color: #6b7280;
    margin-bottom: 0.5rem;
  }

  .empty-hint {
    font-size: 0.875rem;
  }
}
</style>