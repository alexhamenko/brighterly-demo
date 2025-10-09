import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import type { Booking } from '@/Types';
import axios from 'axios';

export const useBookingsStore = defineStore('bookings', () => {
    const bookings = ref<Booking[]>([]);
    const loading = ref(false);

    const upcomingBookings = computed(() =>
        bookings.value.filter(
            booking =>
                booking.status === 'confirmed' &&
                new Date(booking.lesson.scheduled_at) > new Date()
        )
    );

    const pastBookings = computed(() =>
        bookings.value.filter(
            booking =>
                booking.status === 'completed' ||
                new Date(booking.lesson.scheduled_at) < new Date()
        )
    );

    async function fetchBookings() {
        loading.value = true;
        try {
            const response = await axios.get('/api/bookings');
            bookings.value = response.data.data || response.data;
            return response.data;
        } catch (error) {
            console.error('Failed to fetch bookings:', error);
            throw error;
        } finally {
            loading.value = false;
        }
    }

    async function createBooking(lessonId: number, studentId: number) {
        loading.value = true;
        try {
            const response = await axios.post('/api/bookings', {
                lesson_id: lessonId,
                student_id: studentId,
            });
            bookings.value.unshift(response.data);
            return response.data;
        } catch (error) {
            console.error('Failed to create booking:', error);
            throw error;
        } finally {
            loading.value = false;
        }
    }

    async function cancelBooking(bookingId: number) {
        loading.value = true;
        try {
            await axios.delete(`/api/bookings/${bookingId}`);
            bookings.value = bookings.value.filter(b => b.id !== bookingId);
        } catch (error) {
            console.error('Failed to cancel booking:', error);
            throw error;
        } finally {
            loading.value = false;
        }
    }

    return {
        bookings,
        loading,
        upcomingBookings,
        pastBookings,
        fetchBookings,
        createBooking,
        cancelBooking,
    };
});