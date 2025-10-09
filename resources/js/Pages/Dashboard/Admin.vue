<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

interface Props {
  stats: {
    totalUsers: number;
    totalLessons: number;
    totalBookings: number;
    activeSubscriptions: number;
  };
}

defineProps<Props>();
</script>

<template>
  <AppLayout>
    <Head title="Admin Dashboard" />

    <div class="dashboard">
      <h1>⚙️ Admin Dashboard</h1>
      <p class="subtitle">Platform overview and management</p>

      <!-- Stats Grid -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon">👥</div>
          <div class="stat-content">
            <div class="stat-value">{{ stats.totalUsers }}</div>
            <div class="stat-label">Total Users</div>
          </div>
        </div>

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
            <div class="stat-value">{{ stats.totalBookings }}</div>
            <div class="stat-label">Total Bookings</div>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">💳</div>
          <div class="stat-content">
            <div class="stat-value">{{ stats.activeSubscriptions }}</div>
            <div class="stat-label">Active Subscriptions</div>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="section">
        <h2>Quick Actions</h2>
        <div class="actions-grid">
          <Link href="/admin/users" class="action-card">
            <div class="action-icon">👥</div>
            <h3>Manage Users</h3>
            <p>View and manage all platform users</p>
          </Link>

          <Link href="/admin/lessons" class="action-card">
            <div class="action-icon">📚</div>
            <h3>Manage Lessons</h3>
            <p>Oversee all lessons and schedules</p>
          </Link>

          <Link href="/admin/bookings" class="action-card">
            <div class="action-icon">📅</div>
            <h3>Manage Bookings</h3>
            <p>View and manage all bookings</p>
          </Link>

          <Link href="/admin/subscriptions" class="action-card">
            <div class="action-icon">💳</div>
            <h3>Manage Subscriptions</h3>
            <p>Handle subscription plans and billing</p>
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
  margin-top: 3rem;

  h2 {
    margin-bottom: 1.5rem;
  }
}

.actions-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 1.5rem;

  @media (max-width: 1024px) {
    grid-template-columns: repeat(2, 1fr);
  }

  @media (max-width: 640px) {
    grid-template-columns: 1fr;
  }
}

.action-card {
  padding: 2rem;
  background: white;
  border-radius: 0.5rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  text-decoration: none;
  transition: all 0.3s;

  &:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
  }

  .action-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
  }

  h3 {
    font-size: 1.25rem;
    color: #1f2937;
    margin-bottom: 0.5rem;
  }

  p {
    color: #6b7280;
    font-size: 0.875rem;
    margin: 0;
  }
}
</style>