<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import BookingCard from '@/Components/BookingCard.vue';
import type { Booking, PaginatedResponse } from '@/Types';
import { formatDate } from '@/Utils/date';

interface Props {
  bookings: PaginatedResponse<Booking>;
}

const props = defineProps<Props>();

const filter = ref<'all' | 'upcoming' | 'past' | 'cancelled'>('upcoming');

const filteredBookings = computed(() => {
  const now = new Date();

  switch (filter.value) {
    case 'upcoming':
      return props.bookings.data.filter(b =>
          new Date(b.lesson.scheduled_at) > now &&
          b.status === 'confirmed'
      );
    case 'past':
      return props.bookings.data.filter(b =>
          new Date(b.lesson.scheduled_at) < now ||
          b.status === 'completed'
      );
    case 'cancelled':
      return props.bookings.data.filter(b => b.status === 'cancelled');
    default:
      return props.bookings.data;
  }
});

const cancelBooking = (bookingId: number) => {
  if (!confirm('Are you sure you want to cancel this booking?')) return;

  router.delete(`/bookings/${bookingId}`, {
    preserveScroll: true,
  });
};
</script>

<template>
  <AppLayout>
    <Head title="My Bookings" />

    <div class="bookings-page">
      <div class="page-header">
        <div>
          <h1>📅 My Bookings</h1>
          <p>Manage your scheduled lessons</p>
        </div>
        <Link href="/lessons" class="btn btn-primary">
          Book New Lesson
        </Link>
      </div>

      <!-- Filters -->
      <div class="filters">
        <button
            @click="filter = 'upcoming'"
            :class="['filter-btn', { active: filter === 'upcoming' }]"
        >
          Upcoming
          <span class="badge badge-primary">
            {{ bookings.data.filter(b =>
              new Date(b.lesson.scheduled_at) > new Date() &&
              b.status === 'confirmed'
          ).length }}
          </span>
        </button>
        <button
            @click="filter = 'past'"
            :class="['filter-btn', { active: filter === 'past' }]"
        >
          Past
        </button>
        <button
            @click="filter = 'cancelled'"
            :class="['filter-btn', { active: filter === 'cancelled' }]"
        >
          Cancelled
        </button>
        <button
            @click="filter = 'all'"
            :class="['filter-btn', { active: filter === 'all' }]"
        >
          All
        </button>
      </div>

      <!-- Bookings List -->
      <div v-if="filteredBookings.length > 0" class="bookings-list">
        <BookingCard
            v-for="booking in filteredBookings"
            :key="booking.id"
            :booking="booking"
            @cancel="cancelBooking"
        />
      </div>

      <!-- Empty State -->
      <div v-else class="empty-state">
        <div class="empty-icon">📭</div>
        <h3>No bookings found</h3>
        <p v-if="filter === 'upcoming'">
          You don't have any upcoming lessons scheduled
        </p>
        <p v-else-if="filter === 'past'">
          You don't have any past lessons
        </p>
        <p v-else-if="filter === 'cancelled'">
          You don't have any cancelled bookings
        </p>
        <p v-else>
          You haven't booked any lessons yet
        </p>
        <Link href="/lessons" class="btn btn-primary">
          Browse Lessons
        </Link>
      </div>

      <!-- Pagination -->
      <div v-if="bookings.last_page > 1" class="pagination">
        <Link
            v-for="link in bookings.links"
            :key="link.label"
            :href="link.url"
            :class="['pagination-link', { active: link.active }]"
            :preserve-scroll="true"
            v-html="link.label"
        />
      </div>
    </div>
  </AppLayout>
</template>

<style scoped lang="scss">
.bookings-page {
  max-width: 1200px;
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

.filters {
  display: flex;
  gap: 1rem;
  margin-bottom: 2rem;
  padding-bottom: 1rem;
  border-bottom: 2px solid #e5e7eb;
  overflow-x: auto;

  .filter-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    background: transparent;
    border: none;
    border-radius: 0.5rem;
    font-weight: 600;
    color: #6b7280;
    cursor: pointer;
    transition: all 0.3s;
    white-space: nowrap;

    &:hover {
      background: #f3f4f6;
      color: #1f2937;
    }

    &.active {
      background: #4f46e5;
      color: white;

      .badge {
        background: white;
        color: #4f46e5;
      }
    }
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

  .empty-icon {
    font-size: 5rem;
    margin-bottom: 1rem;
  }

  h3 {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
    color: #1f2937;
  }

  p {
    color: #6b7280;
    font-size: 1.125rem;
    margin-bottom: 2rem;
  }
}

.pagination {
  display: flex;
  justify-content: center;
  gap: 0.5rem;
  margin-top: 2rem;

  &-link {
    padding: 0.5rem 1rem;
    border: 1px solid #d1d5db;
    background: white;
    border-radius: 0.375rem;
    text-decoration: none;
    color: #6b7280;
    transition: all 0.3s;

    &:hover:not(.active) {
      background: #f3f4f6;
    }

    &.active {
      background: #4f46e5;
      color: white;
      border-color: #4f46e5;
    }
  }
}
</style>