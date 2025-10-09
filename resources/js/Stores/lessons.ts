import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import type { Lesson, PaginatedResponse } from '@/Types';
import axios from 'axios';

export const useLessonsStore = defineStore('lessons', () => {
    const lessons = ref<Lesson[]>([]);
    const currentLesson = ref<Lesson | null>(null);
    const loading = ref(false);
    const filters = ref({
        subject: '',
        grade_level: null as number | null,
        available: false,
    });

    const availableLessons = computed(() =>
        lessons.value.filter(lesson => lesson.is_available)
    );

    async function fetchLessons(params = {}) {
        loading.value = true;
        try {
            const response = await axios.get<PaginatedResponse<Lesson>>('/api/lessons', {
                params: { ...filters.value, ...params }
            });
            lessons.value = response.data.data;
            return response.data;
        } catch (error) {
            console.error('Failed to fetch lessons:', error);
            throw error;
        } finally {
            loading.value = false;
        }
    }

    async function fetchLesson(id: number) {
        loading.value = true;
        try {
            const response = await axios.get<Lesson>(`/api/lessons/${id}`);
            currentLesson.value = response.data;
            return response.data;
        } catch (error) {
            console.error('Failed to fetch lesson:', error);
            throw error;
        } finally {
            loading.value = false;
        }
    }

    function setFilters(newFilters: Partial<typeof filters.value>) {
        filters.value = { ...filters.value, ...newFilters };
    }

    function clearFilters() {
        filters.value = {
            subject: '',
            grade_level: null,
            available: false,
        };
    }

    return {
        lessons,
        currentLesson,
        loading,
        filters,
        availableLessons,
        fetchLessons,
        fetchLesson,
        setFilters,
        clearFilters,
    };
});