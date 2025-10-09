<script setup lang="ts">
import { onMounted, onUnmounted } from 'vue';

interface Props {
  show: boolean;
  maxWidth?: 'sm' | 'md' | 'lg' | 'xl';
  closeable?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
  maxWidth: 'md',
  closeable: true,
});

const emit = defineEmits<{
  close: [];
}>();

const close = () => {
  if (props.closeable) {
    emit('close');
  }
};

const closeOnEscape = (e: KeyboardEvent) => {
  if (e.key === 'Escape' && props.show && props.closeable) {
    close();
  }
};

onMounted(() => {
  document.addEventListener('keydown', closeOnEscape);
});

onUnmounted(() => {
  document.removeEventListener('keydown', closeOnEscape);
});
</script>

<template>
  <Teleport to="body">
    <Transition name="modal">
      <div v-show="show" class="modal-overlay" @click.self="close">
        <div :class="['modal', `modal-${maxWidth}`]">
          <slot />
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<style scoped lang="scss">
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  padding: 1rem;
}

.modal {
  background: white;
  border-radius: 0.5rem;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 20px 25px rgba(0, 0, 0, 0.15);
  width: 100%;

  &-sm {
    max-width: 400px;
  }

  &-md {
    max-width: 600px;
  }

  &-lg {
    max-width: 800px;
  }

  &-xl {
    max-width: 1200px;
  }
}

// Animations
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;

  .modal {
    transition: transform 0.3s ease;
  }
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;

  .modal {
    transform: scale(0.9);
  }
}
</style>