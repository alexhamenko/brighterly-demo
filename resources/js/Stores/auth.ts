import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import type { User } from '@/Types';

export const useAuthStore = defineStore('auth', () => {
    const user = ref<User | null>(null);

    const isAuthenticated = computed(() => user.value !== null);
    const isParent = computed(() => user.value?.role === 'parent');
    const isTeacher = computed(() => user.value?.role === 'teacher');
    const isStudent = computed(() => user.value?.role === 'student');
    const isAdmin = computed(() => user.value?.role === 'admin');

    function setUser(newUser: User) {
        user.value = newUser;
    }

    function clearUser() {
        user.value = null;
    }

    return {
        user,
        isAuthenticated,
        isParent,
        isTeacher,
        isStudent,
        isAdmin,
        setUser,
        clearUser,
    };
});