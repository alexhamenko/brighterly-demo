<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import type { PageProps } from '@/Types';

const page = usePage<PageProps>();
const user = computed(() => page.props.auth.user);

const navigation = computed(() => {
  const role = user.value?.role;

  const items = [
    { name: 'Dashboard', href: '/dashboard', roles: ['admin', 'teacher', 'parent', 'student'] },
    { name: 'Lessons', href: '/lessons', roles: ['admin', 'teacher', 'parent', 'student'] },
    { name: 'My Bookings', href: '/bookings', roles: ['parent', 'student'] },
  ];

  return items.filter(item => role && item.roles.includes(role));
});

const getRoleBadgeClass = (role: string) => {
  const classes: Record<string, string> = {
    admin: 'badge-danger',
    teacher: 'badge-primary',
    parent: 'badge-success',
    student: 'badge-warning',
  };
  return classes[role] || 'badge-primary';
};
</script>

<template>
  <nav class="navbar">
    <div class="container">
      <div class="navbar-content">
        <Link href="/" class="logo">
          🎓 MathKids
        </Link>

        <div class="nav-links">
          <Link
              v-for="item in navigation"
              :key="item.href"
              :href="item.href"
              class="nav-link"
          >
            {{ item.name }}
          </Link>
        </div>

        <div class="user-menu">
          <span class="user-name">{{ user.name }}</span>
          <span class="badge" :class="getRoleBadgeClass(user.role)">
            {{ user.role }}
          </span>
          <Link href="/logout" method="post" as="button" class="btn btn-sm btn-outline">
            Logout
          </Link>
        </div>
      </div>
    </div>
  </nav>
</template>

<style scoped lang="scss">
.navbar {
  background: white;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  padding: 1rem 0;
  position: sticky;
  top: 0;
  z-index: 100;

  .navbar-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .logo {
    text-decoration: none;
    color: #4f46e5;
    font-size: 1.5rem;
    font-weight: 700;

    &:hover {
      color: #4338ca;
    }
  }

  .nav-links {
    display: flex;
    gap: 2rem;

    @media (max-width: 768px) {
      display: none;
    }

    .nav-link {
      text-decoration: none;
      color: #6b7280;
      font-weight: 500;
      transition: color 0.3s;

      &:hover {
        color: #4f46e5;
      }

      &.router-link-active {
        color: #4f46e5;
        font-weight: 600;
      }
    }
  }

  .user-menu {
    display: flex;
    align-items: center;
    gap: 1rem;

    @media (max-width: 768px) {
      .user-name {
        display: none;
      }
    }

    .user-name {
      font-weight: 600;
      color: #1f2937;
    }
  }
}
</style>