<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import type { PageProps } from '@/Types';

const page = usePage<PageProps>();
const user = computed(() => page.props.auth.user);

const logout = () => {
  if (confirm('Are you sure you want to logout?')) {
    // Inertia form submission
    window.location.href = '/logout';
  }
};

const navItems = computed(() => {
  const role = user.value.role;

  const items = [
    { name: 'Dashboard', href: '/dashboard', roles: ['admin', 'teacher', 'parent', 'student'] },
    { name: 'Lessons', href: '/lessons', roles: ['admin', 'teacher', 'parent', 'student'] },
  ];

  if (role === 'parent') {
    items.push({ name: 'My Bookings', href: '/bookings', roles: ['parent'] });
    items.push({ name: 'Subscriptions', href: '/subscriptions', roles: ['parent'] });
  }

  if (role === 'teacher') {
    items.push({ name: 'My Lessons', href: '/lessons/mine', roles: ['teacher'] });
  }

  return items.filter(item => item.roles.includes(role));
});
</script>

<template>
  <div class="app-layout">
    <!-- Navbar -->
    <nav class="navbar">
      <div class="container">
        <div class="navbar-content">
          <Link href="/" class="logo">
            <h2>🎓 MathKids</h2>
          </Link>

          <div class="nav-links">
            <Link
                v-for="item in navItems"
                :key="item.href"
                :href="item.href"
                class="nav-link"
            >
              {{ item.name }}
            </Link>
          </div>

          <div class="user-menu">
            <span class="user-name">{{ user.name }}</span>
            <span class="badge badge-primary">{{ user.role }}</span>
            <button @click="logout" class="btn btn-sm btn-outline">
              Logout
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Flash Messages -->
    <div v-if="$page.props.flash?.success" class="flash flash-success">
      {{ $page.props.flash.success }}
    </div>
    <div v-if="$page.props.flash?.error" class="flash flash-error">
      {{ $page.props.flash.error }}
    </div>

    <!-- Main Content -->
    <main class="main-content">
      <div class="container">
        <slot />
      </div>
    </main>
  </div>
</template>

<style scoped lang="scss">
.app-layout {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.navbar {
  background: white;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  padding: 1rem 0;

  &-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .logo {
    text-decoration: none;
    color: #4f46e5;

    h2 {
      margin: 0;
      font-size: 1.5rem;
    }
  }

  .nav-links {
    display: flex;
    gap: 2rem;

    .nav-link {
      text-decoration: none;
      color: #6b7280;
      font-weight: 500;
      transition: color 0.3s;

      &:hover {
        color: #4f46e5;
      }
    }
  }

  .user-menu {
    display: flex;
    align-items: center;
    gap: 1rem;

    .user-name {
      font-weight: 600;
    }
  }
}

.flash {
  padding: 1rem;
  margin: 1rem auto;
  max-width: 1200px;
  border-radius: 0.5rem;
  font-weight: 500;

  &-success {
    background: #d1fae5;
    color: #065f46;
  }

  &-error {
    background: #fee2e2;
    color: #991b1b;
  }
}

.main-content {
  flex: 1;
  padding: 2rem 0;
}

@media (max-width: 768px) {
  .navbar {
    &-content {
      flex-direction: column;
      gap: 1rem;
    }

    .nav-links {
      flex-direction: column;
      text-align: center;
      gap: 0.5rem;
    }

    .user-menu {
      flex-direction: column;
    }
  }
}
</style>