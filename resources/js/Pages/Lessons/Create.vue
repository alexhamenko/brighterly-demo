<script setup lang="ts">
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const form = useForm({
  title: '',
  description: '',
  subject: 'math' as 'math' | 'algebra' | 'geometry' | 'calculus',
  grade_level: 1,
  duration: 60,
  max_students: 5,
  price: 25,
  scheduled_at: '',
  meeting_link: '',
});

const subjects = [
  { value: 'math', label: 'Math' },
  { value: 'algebra', label: 'Algebra' },
  { value: 'geometry', label: 'Geometry' },
  { value: 'calculus', label: 'Calculus' },
];

const durations = [
  { value: 30, label: '30 minutes' },
  { value: 45, label: '45 minutes' },
  { value: 60, label: '1 hour' },
  { value: 90, label: '1.5 hours' },
];

const submit = () => {
  form.post(route('lessons.store'), {
    onSuccess: () => {
      form.reset();
    },
  });
};

const cancel = () => {
  router.visit(route('dashboard'));
};

// Set minimum datetime to now
const getMinDatetime = () => {
  const now = new Date();
  now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
  return now.toISOString().slice(0, 16);
};
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Create Lesson" />

    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Create New Lesson
      </h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
          <div class="p-6">
            <form @submit.prevent="submit" class="space-y-6">
              <!-- Title -->
              <div>
                <InputLabel for="title" value="Lesson Title *" />
                <TextInput
                  id="title"
                  v-model="form.title"
                  type="text"
                  class="mt-1 block w-full"
                  placeholder="e.g., Introduction to Algebra"
                  required
                  autofocus
                />
                <InputError :message="form.errors.title" class="mt-2" />
              </div>

              <!-- Description -->
              <div>
                <InputLabel for="description" value="Description *" />
                <textarea
                  id="description"
                  v-model="form.description"
                  rows="4"
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                  placeholder="Describe what students will learn in this lesson..."
                  required
                ></textarea>
                <InputError :message="form.errors.description" class="mt-2" />
              </div>

              <!-- Subject and Grade Level -->
              <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                  <InputLabel for="subject" value="Subject *" />
                  <select
                    id="subject"
                    v-model="form.subject"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    required
                  >
                    <option v-for="subject in subjects" :key="subject.value" :value="subject.value">
                      {{ subject.label }}
                    </option>
                  </select>
                  <InputError :message="form.errors.subject" class="mt-2" />
                </div>

                <div>
                  <InputLabel for="grade_level" value="Grade Level *" />
                  <select
                    id="grade_level"
                    v-model="form.grade_level"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    required
                  >
                    <option v-for="grade in 12" :key="grade" :value="grade">
                      Grade {{ grade }}
                    </option>
                  </select>
                  <InputError :message="form.errors.grade_level" class="mt-2" />
                </div>
              </div>

              <!-- Duration and Max Students -->
              <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                  <InputLabel for="duration" value="Duration *" />
                  <select
                    id="duration"
                    v-model="form.duration"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    required
                  >
                    <option v-for="duration in durations" :key="duration.value" :value="duration.value">
                      {{ duration.label }}
                    </option>
                  </select>
                  <InputError :message="form.errors.duration" class="mt-2" />
                </div>

                <div>
                  <InputLabel for="max_students" value="Maximum Students *" />
                  <TextInput
                    id="max_students"
                    v-model.number="form.max_students"
                    type="number"
                    class="mt-1 block w-full"
                    min="1"
                    max="10"
                    required
                  />
                  <InputError :message="form.errors.max_students" class="mt-2" />
                  <p class="mt-1 text-sm text-gray-500">Between 1 and 10 students</p>
                </div>
              </div>

              <!-- Price and Scheduled At -->
              <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                  <InputLabel for="price" value="Price (USD) *" />
                  <div class="relative mt-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">$</span>
                    <TextInput
                      id="price"
                      v-model.number="form.price"
                      type="number"
                      class="block w-full pl-7"
                      min="0"
                      step="0.01"
                      placeholder="25.00"
                      required
                    />
                  </div>
                  <InputError :message="form.errors.price" class="mt-2" />
                </div>

                <div>
                  <InputLabel for="scheduled_at" value="Scheduled Date & Time *" />
                  <TextInput
                    id="scheduled_at"
                    v-model="form.scheduled_at"
                    type="datetime-local"
                    class="mt-1 block w-full"
                    :min="getMinDatetime()"
                    required
                  />
                  <InputError :message="form.errors.scheduled_at" class="mt-2" />
                </div>
              </div>

              <!-- Meeting Link -->
              <div>
                <InputLabel for="meeting_link" value="Meeting Link (Optional)" />
                <TextInput
                  id="meeting_link"
                  v-model="form.meeting_link"
                  type="url"
                  class="mt-1 block w-full"
                  placeholder="https://zoom.us/j/..."
                />
                <InputError :message="form.errors.meeting_link" class="mt-2" />
                <p class="mt-1 text-sm text-gray-500">
                  You can add this later if you don't have it yet
                </p>
              </div>

              <!-- Form Actions -->
              <div class="flex items-center justify-end gap-4 border-t pt-6">
                <SecondaryButton type="button" @click="cancel" :disabled="form.processing">
                  Cancel
                </SecondaryButton>
                <PrimaryButton :disabled="form.processing">
                  <span v-if="form.processing">Creating...</span>
                  <span v-else>Create Lesson</span>
                </PrimaryButton>
              </div>
            </form>
          </div>
        </div>

        <!-- Help Text -->
        <div class="mt-6 rounded-lg bg-blue-50 p-4">
          <div class="flex">
            <div class="shrink-0">
              <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
              </svg>
            </div>
            <div class="ml-3 flex-1">
              <h3 class="text-sm font-medium text-blue-800">Tips for Creating a Great Lesson</h3>
              <div class="mt-2 text-sm text-blue-700">
                <ul class="list-disc space-y-1 pl-5">
                  <li>Use a clear, descriptive title that tells students what they'll learn</li>
                  <li>Include specific learning objectives in the description</li>
                  <li>Set a realistic price based on the lesson duration and complexity</li>
                  <li>Schedule lessons at least 24 hours in advance</li>
                  <li>Add the meeting link before the lesson starts</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
