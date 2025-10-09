<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import LessonCard from '@/Components/LessonCard.vue';
import type { Lesson } from '@/Types';
import { formatDate } from '@/Utils/date';

interface Props {
  upcomingLessons: Lesson[];
  stats: {
    totalLessons: number;
    upcomingLessons: number;
    completedLessons: number;
    totalStudents: number;
  };
}

defineProps<Props>();
</script>

<template>
  <AppLayout>
    <Head title="Teacher Dashboard" />

    <div class="dashboard">
      <div class="page-header">
        <div>
          <h1>👨‍🏫 Teacher Dashboard</h1>
          <p>Manage your lessons and students</p>
        </div>
        <Link href="/lessons/create" class="btn btn-primary">
          + Create Lesson
        </Link>
      </div>

      <!-- Stats Grid -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon">📚</div>
          <div class="stat-content">
            <div class="stat-value">{{ stats.totalLessons }}</div>
            <div class="stat-label">Total Lessons</div>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">📅</div>
          <div class="stat-content">
            <div class="stat-value">{{ stats.upcomingLessons }}</div>
            <div class="stat-label">Upcoming</div>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">✅</div>
          <div class="stat-content">
            <div class="stat-value">{{ stats.completedLessons }}</div>
            <div class="stat-label">Completed</div>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">👥</div>
          <div class="stat-content">
            <div class="stat-value">{{ stats.totalStudents }}</div>
            <div class="stat-label">Total Students</div>
          </div>
        </div>
      </div>

      <!-- Upcoming Lessons -->
      <div class="section">
        <div class="section-header">
          <h2>Upcoming Lessons</h2>
          <Link href="/lessons/mine" class="btn btn-outline">
            View All
          </Link>
        </div>

        <div v-if="upcomingLessons.length > 0" class="lessons-grid">
          <LessonCard
              v-for="lesson in upcomingLessons"
              :key="lesson.id"
              :lesson="lesson"
              :show-teacher="false"
          />
        </div>

        <div v-else class="empty-state">
          <p>No upcoming lessons</p>
          <Link href="/lessons/create" class="btn btn-primary">
            Create Your First Lesson
          </Link>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<style scoped lang="scss">
.dashboard {
  max-width: 1400px;
  margin: 0 auto;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;

  h1 {
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
  }

  p {
    color: #6b7280;
    font-size: 1.125rem;
  }

  @media (max-width: 768px) {
    flex-direction: column;
    gap: 1rem;
    align-items: flex-start;
  }
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 1.5rem;
  margin-bottom: 3rem;

  @media (max-width: 1024px) {
    grid-template-columns: repeat(2, 1fr);
  }

  @media (max-width: 640px) {
    grid-template-columns: 1fr;
  }
}

.stat-card {
  display: flex;
  ali