<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Lesson, PaginatedResponse } from '@/Types';

interface Props {
  lessons: PaginatedResponse<Lesson>;
  filters: {
    subject?: string;
    grade_level?: number;
    available?: boolean;
  };
}

const props = defineProps<Props>();

const subjects = [
  { value: '', label: 'All Subjects' },
  { value: 'math', label: 'Math' },
  { value: 'algebra', label: 'Algebra' },
  { value: 'geometry', label: 'Geometry' },
  { value: 'calculus', label: 'Calculus' },
];

const priceRanges = [
  { value: '', label: 'Any Price' },
  { value: '0-25', label: 'Under $25' },
  { value: '25-50', label: '$25 - $50' },
  { value: '50-100', label: '$50 - $100' },
  { value: '100+', label: '$100+' },
];

const selectedSubject = ref(props.filters.subject || '');
const selectedGrade = ref(props.filters.grade_level || '');
const showAvailableOnly = ref(props.filters.available || false);
const searchQuery = ref(props.filters.search || '');
const selectedPriceRange = ref(props.filters.price_range || '');
const selectedTeacher = ref(props.filters.teacher || '');
const sortBy = ref(props.filters.sort || 'scheduled_at');

const applyFilters = () => {
  router.get('/lessons', {
    subject: selectedSubject.value || undefined,
    grade_level: selectedGrade.value || undefined,
    available: showAvailableOnly.value || undefined,
    search: searchQuery.value || undefined,
    price_range: selectedPriceRange.value || undefined,
    teacher: selectedTeacher.value || undefined,
    sort: sortBy.value !== 'scheduled_at' ? sortBy.value : undefined,
  }, {
    preserveState: true,
    preserveScroll: true,
  });
};

const clearFilters = () => {
  selectedSubject.value = '';
  selectedGrade.value = '';
  showAvailableOnly.value = false;
  searchQuery.value = '';
  selectedPriceRange.value = '';
  selectedTeacher.value = '';
  sortBy.value = 'scheduled_at';
  applyFilters();
};

const formatDate = (date: string) => {
  return new Date(date).toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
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
</script>

<template>
  <AppLayout>
    <Head title="Browse Lessons" />

    <div class="lessons-page">
      <div class="page-header">
        <h1>📚 Browse Lessons</h1>
        <p>Find the perfect math lesson for your child</p>
      </div>

      <!-- Search Bar -->
      <div class="card search-card">
        <div class="search-wrapper">
          <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
          <input
            v-model="searchQuery"
            @input="applyFilters"
            type="text"
            placeholder="Search lessons by title, teacher, or description..."
            class="search-input"
          />
          <button v-if="searchQuery" @click="searchQuery = ''; applyFilters()" class="clear-search">
            ✕
          </button>
        </div>
      </div>

      <!-- Filters -->
      <div class="card filters-card">
        <div class="filters-header">
          <h3>Filter Lessons</h3>
          <button @click="clearFilters" class="clear-filters-btn">Clear All</button>
        </div>
        <div class="filters-grid">
          <div class="form-group">
            <label>Subject</label>
            <select v-model="selectedSubject" @change="applyFilters">
              <option v-for="subject in subjects" :key="subject.value" :value="subject.value">
                {{ subject.label }}
              </option>
            </select>
          </div>

          <div class="form-group">
            <label>Grade Level</label>
            <select v-model="selectedGrade" @change="applyFilters">
              <option value="">All Grades</option>
              <option v-for="grade in 12" :key="grade" :value="grade">
                Grade {{ grade }}
              </option>
            </select>
          </div>

          <div class="form-group">
            <label>Price Range</label>
            <select v-model="selectedPriceRange" @change="applyFilters">
              <option v-for="range in priceRanges" :key="range.value" :value="range.value">
                {{ range.label }}
              </option>
            </select>
          </div>

          <div class="form-group">
            <label>Sort By</label>
            <select v-model="sortBy" @change="applyFilters">
              <option value="scheduled_at">Upcoming First</option>
              <option value="price_asc">Price: Low to High</option>
              <option value="price_desc">Price: High to Low</option>
              <option value="created_at">Newest First</option>
            </select>
          </div>

          <div class="form-group checkbox-group">
            <label class="checkbox-label">
              <input type="checkbox" v-model="showAvailableOnly" @change="applyFilters">
              <span>Available spots only</span>
            </label>
          </div>
        </div>
      </div>

      <!-- Lessons Grid -->
      <div v-if="lessons.data.length > 0" class="lessons-grid">
        <div v-for="lesson in lessons.data" :key="lesson.id" class="card lesson-card">
          <div class="lesson-header">
            <div>
              <h3>{{ lesson.title }}</h3>
              <p class="lesson-subject">{{ lesson.subject }}</p>
            </div>
            <div class="lesson-price">{{ formatPrice(lesson.price) }}</div>
          </div>

          <div class="lesson-body">
            <p class="lesson-description">{{ lesson.description }}</p>

            <div class="lesson-meta">
              <div class="meta-item">
                <span class="meta-icon">👨‍🏫</span>
                <span>{{ lesson.teacher.name }}</span>
              </div>
              <div class="meta-item">
                <span class="meta-icon">📅</span>
                <span>{{ formatDate(lesson.scheduled_at) }}</span>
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

            <div class="lesson-availability">
              <span v-if="lesson.is_available" class="badge badge-success">
                Available ({{ lesson.max_students - lesson.bookings_count }} spots left)
              </span>
              <span v-else class="badge badge-danger">
                Fully Booked
              </span>
            </div>
          </div>

          <div class="lesson-footer">
            <Link :href="`/lessons/${lesson.id}`" class="btn btn-primary btn-block">
              View Details
            </Link>
          </div>
        </div>
      </div>

      <div v-else class="empty-state">
        <div class="empty-icon">🔍</div>
        <h3>No lessons found</h3>
        <p>No lessons match your current filters. Try adjusting your search criteria.</p>
        <button @click="clearFilters" class="btn btn-secondary">
          Clear All Filters
        </button>
      </div>

      <!-- Pagination -->
      <div v-if="lessons.last_page > 1" class="pagination">
        <button
            v-for="page in lessons.last_page"
            :key="page"
            @click="router.get(`/lessons?page=${page}`)"
            :class="['pagination-btn', { active: page === lessons.current_page }]"
        >
          {{ page }}
        </button>
      </div>
    </div>
  </AppLayout>
</template>

<style scoped lang="scss">
.page-header {
  margin-bottom: 2rem;

  h1 {
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
  }

  p {
    color: #6b7280;
    font-size: 1.125rem;
  }
}

.search-card {
  margin-bottom: 1.5rem;

  .search-wrapper {
    position: relative;
    display: flex;
    align-items: center;

    .search-icon {
      position: absolute;
      left: 1rem;
      width: 1.25rem;
      height: 1.25rem;
      color: #9ca3af;
    }

    .search-input {
      width: 100%;
      padding: 0.75rem 3rem 0.75rem 3rem;
      border: 2px solid #e5e7eb;
      border-radius: 0.5rem;
      font-size: 1rem;
      transition: all 0.3s;

      &:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
      }
    }

    .clear-search {
      position: absolute;
      right: 1rem;
      background: #e5e7eb;
      border: none;
      border-radius: 50%;
      width: 1.5rem;
      height: 1.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s;
      color: #6b7280;

      &:hover {
        background: #d1d5db;
        color: #1f2937;
      }
    }
  }
}

.filters-card {
  margin-bottom: 2rem;

  .filters-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e5e7eb;

    h3 {
      font-size: 1.125rem;
      font-weight: 600;
      color: #1f2937;
      margin: 0;
    }

    .clear-filters-btn {
      background: none;
      border: none;
      color: #4f46e5;
      font-weight: 600;
      cursor: pointer;
      transition: color 0.3s;

      &:hover {
        color: #4338ca;
        text-decoration: underline;
      }
    }
  }

  .filters-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    align-items: end;

    @media (max-width: 768px) {
      grid-template-columns: 1fr;
    }
  }

  .checkbox-group {
    display: flex;
    align-items: flex-end;
    padding-bottom: 0.5rem;
  }

  .checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    font-weight: 600;

    input[type="checkbox"] {
      width: auto;
      cursor: pointer;
    }
  }
}

.empty-state {
  .empty-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
  }

  h3 {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #1f2937;
  }
}

.lessons-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.lesson-card {
  display: flex;
  flex-direction: column;
  transition: transform 0.3s, box-shadow 0.3s;

  &:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
  }

  .lesson-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 1rem;

    h3 {
      margin: 0;
      font-size: 1.25rem;
    }

    .lesson-subject {
      text-transform: capitalize;
      color: #6b7280;
      font-size: 0.875rem;
      margin: 0.25rem 0 0 0;
    }

    .lesson-price {
      font-size: 1.5rem;
      font-weight: 700;
      color: #4f46e5;
    }
  }

  .lesson-body {
    flex: 1;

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

        .meta-icon {
          font-size: 1.125rem;
        }
      }
    }

    .lesson-availability {
      margin-bottom: 1rem;
    }
  }

  .lesson-footer {
    margin-top: auto;

    .btn-block {
      width: 100%;
      justify-content: center;
    }
  }
}

.pagination {
  display: flex;
  justify-content: center;
  gap: 0.5rem;

  &-btn {
    padding: 0.5rem 1rem;
    border: 1px solid #d1d5db;
    background: white;
    border-radius: 0.375rem;
    cursor: pointer;
    transition: all 0.3s;

    &:hover {
      background: #f3f4f6;
    }

    &.active {
      background: #4f46e5;
      color: white;
      border-color: #4f46e5;
    }
  }
}

.empty-state {
  text-align: center;
  padding: 4rem 2rem;

  p {
    font-size: 1.125rem;
    color: #6b7280;
    margin-bottom: 1rem;
  }
}
</style>