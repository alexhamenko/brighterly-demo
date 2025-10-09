<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
  <div>
    <Head title="Welcome to MathKids" />

    <div class="welcome-page">
      <div class="hero">
        <div class="container">
          <h1>🎓 Welcome to MathKids</h1>
          <p class="hero-subtitle">
            Online math tutoring platform for kids. Learn with the best teachers!
          </p>

          <div class="hero-actions">
            <Link href="/register" class="btn btn-primary btn-lg">
              Get Started
            </Link>
            <Link href="/login" class="btn btn-outline btn-lg">
              Sign In
            </Link>
          </div>
        </div>
      </div>

      <div class="features">
        <div class="container">
          <h2 class="text-center">Why Choose MathKids?</h2>

          <div class="grid grid-cols-3">
            <div class="feature-card">
              <div class="feature-icon">👨‍🏫</div>
              <h3>Expert Teachers</h3>
              <p>Learn from certified math teachers with years of experience</p>
            </div>

            <div class="feature-card">
              <div class="feature-icon">📅</div>
              <h3>Flexible Schedule</h3>
              <p>Book lessons at times that work for you and your family</p>
            </div>

            <div class="feature-card">
              <div class="feature-icon">💻</div>
              <h3>Online Learning</h3>
              <p>Study from anywhere with our interactive online platform</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped lang="scss">
.welcome-page {
  min-height: 100vh;
}

.hero {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 6rem 0;
  text-align: center;

  h1 {
    font-size: 3.5rem;
    margin-bottom: 1rem;
  }

  &-subtitle {
    font-size: 1.5rem;
    margin-bottom: 2rem;
    opacity: 0.9;
  }

  &-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
  }
}

.features {
  padding: 4rem 0;

  h2 {
    font-size: 2.5rem;
    margin-bottom: 3rem;
  }

  .feature-card {
    text-align: center;
    padding: 2rem;

    .feature-icon {
      font-size: 4rem;
      margin-bottom: 1rem;
    }

    h3 {
      font-size: 1.5rem;
      margin-bottom: 1rem;
    }

    p {
      color: #6b7280;
    }
  }
}

@media (max-width: 768px) {
  .hero {
    h1 {
      font-size: 2rem;
    }

    &-subtitle {
      font-size: 1.125rem;
    }

    &-actions {
      flex-direction: column;
      align-items: center;
    }
  }
}
</style>