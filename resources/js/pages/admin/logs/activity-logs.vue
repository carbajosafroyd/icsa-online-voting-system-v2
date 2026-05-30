<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { type BreadcrumbItem } from '@/types';

interface ActivityLog {
  id: number;
  user_id: number;
  user_name: string;
  user_email: string;
  student_id: string;
  course: string;
  year_level: string;
  section: string;
  action: string;
  description: string;
  created_at: string;
}

interface PaginatedLogs {
  data: ActivityLog[];
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
  from: number;
  to: number;
}

interface Filters {
  search?: string;
  course?: string;
  year_level?: string;
  action?: string;
}

const props = defineProps<{
  logs: PaginatedLogs;
  filters: Filters;
}>();

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Logs', href: '#' },
  { title: 'Activity Logs', href: '/admin/logs/activity' },
];

const search = ref(props.filters.search || '');
const filterCourse = ref<string | null>(props.filters.course || null);
const filterYear = ref<string | null>(props.filters.year_level || null);
const filterAction = ref<string | null>(props.filters.action || null);

const courseDropdownOpen = ref(false);
const yearDropdownOpen = ref(false);
const actionDropdownOpen = ref(false);

const courseOptions = [
  { label: 'All Courses', value: null },
  { label: 'BSIT', value: 'BSIT' },
  { label: 'BSIS', value: 'BSIS' },
];

const yearOptions = [
  { label: 'All Year Levels', value: null },
  { label: '1st Year', value: '1' },
  { label: '2nd Year', value: '2' },
  { label: '3rd Year', value: '3' },
  { label: '4th Year', value: '4' },
];

const actionOptions = [
  { label: 'All Actions', value: null },
  { label: 'Updated', value: 'UPDATED' },
  { label: 'Deleted', value: 'DELETED' },
];

function selectCourseOption(option: { label: string; value: string | null }) {
  filterCourse.value = option.value;
  courseDropdownOpen.value = false;
  applyFilters();
}

function selectYearOption(option: { label: string; value: string | null }) {
  filterYear.value = option.value;
  yearDropdownOpen.value = false;
  applyFilters();
}

function selectActionOption(option: { label: string; value: string | null }) {
  filterAction.value = option.value;
  actionDropdownOpen.value = false;
  applyFilters();
}

function toggleCourseDropdown() {
  courseDropdownOpen.value = !courseDropdownOpen.value;
  yearDropdownOpen.value = false;
  actionDropdownOpen.value = false;
}

function toggleYearDropdown() {
  yearDropdownOpen.value = !yearDropdownOpen.value;
  courseDropdownOpen.value = false;
  actionDropdownOpen.value = false;
}

function toggleActionDropdown() {
  actionDropdownOpen.value = !actionDropdownOpen.value;
  courseDropdownOpen.value = false;
  yearDropdownOpen.value = false;
}

function applyFilters() {
  const params = {
    search: search.value || undefined,
    course: filterCourse.value || undefined,
    year_level: filterYear.value || undefined,
    action: filterAction.value || undefined,
  };
  
  router.get('/admin/logs/activity', params, {
    preserveState: true,
    preserveScroll: true,
  });
}

function clearFilters() {
  search.value = '';
  filterCourse.value = null;
  filterYear.value = null;
  filterAction.value = null;
  router.get('/admin/logs/activity');
}

function goToPage(page: number) {
  if (page < 1 || page > props.logs.last_page) return;
  router.get('/admin/logs/activity', {
    ...props.filters,
    page,
  }, {
    preserveState: true,
    preserveScroll: true,
  });
}
</script>

<template>
  <Head title="Activity Logs" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-4">
      <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-gray-100">Activity Logs</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">
          Forensic records of all user updates and account deletions.
        </p>
      </div>

      <!-- Search & Filters -->
      <section class="bg-card rounded-xl shadow-sm p-4 mb-6 border">
        <div class="flex flex-col md:flex-row md:items-center gap-4">
          <div class="flex items-center flex-1 bg-muted/50 rounded-lg px-3 py-2 gap-2">
            <svg class="w-5 h-5 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/>
            </svg>
            <input 
              v-model="search" 
              @keyup.enter="applyFilters"
              type="search" 
              placeholder="Search by name, email, student ID or action" 
              class="bg-transparent w-full text-sm focus:outline-none" 
            />
          </div>

          <div class="flex gap-2 items-center">
            <div class="relative">
              <button @click.stop="toggleActionDropdown" class="flex items-center justify-between px-4 py-2 rounded-xl border border-slate-300 dark:border-purple-700 bg-white dark:bg-purple-950/40 dark:text-purple-100 text-sm min-w-[9rem]">
                <span>{{ actionOptions.find(o => o.value === filterAction)?.label ?? 'All Actions' }}</span>
                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': actionDropdownOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
              </button>
              <div v-if="actionDropdownOpen" class="absolute z-50 mt-2 w-44 rounded-xl border-2 border-purple-800 bg-white dark:bg-purple-900 shadow-xl overflow-hidden">
                <div v-for="opt in actionOptions" :key="String(opt.value)" @click="selectActionOption(opt)" class="px-4 py-2 cursor-pointer hover:bg-purple-100 dark:hover:bg-purple-800 text-sm">{{ opt.label }}</div>
              </div>
            </div>

            <div class="relative">
              <button @click.stop="toggleCourseDropdown" class="flex items-center justify-between px-4 py-2 rounded-xl border border-slate-300 dark:border-purple-700 bg-white dark:bg-purple-950/40 dark:text-purple-100 text-sm min-w-[9rem]">
                <span>{{ courseOptions.find(o => o.value === filterCourse)?.label ?? 'All Courses' }}</span>
                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': courseDropdownOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
              </button>
              <div v-if="courseDropdownOpen" class="absolute z-50 mt-2 w-44 rounded-xl border-2 border-purple-800 bg-white dark:bg-purple-900 shadow-xl overflow-hidden">
                <div v-for="opt in courseOptions" :key="String(opt.value)" @click="selectCourseOption(opt)" class="px-4 py-2 cursor-pointer hover:bg-purple-100 dark:hover:bg-purple-800 text-sm">{{ opt.label }}</div>
              </div>
            </div>

            <button @click="clearFilters" class="px-3 py-2 text-sm hover:bg-accent rounded-lg transition">Clear</button>
          </div>
        </div>
      </section>

      <!-- Table -->
      <section class="bg-card rounded-xl shadow-md p-4 border">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-border">
            <thead>
              <tr class="text-left text-sm text-muted-foreground">
                <th class="py-3 px-4 font-semibold">Timestamp</th>
                <th class="py-3 px-4 font-semibold">User Info</th>
                <th class="py-3 px-4 font-semibold">Course / Year</th>
                <th class="py-3 px-4 font-semibold">Action</th>
                <th class="py-3 px-4 font-semibold">Description</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-border text-sm">
              <tr v-for="log in props.logs.data" :key="log.id" class="hover:bg-muted/50 transition">
                <td class="py-3 px-4 text-xs text-muted-foreground">
                  {{ new Date(log.created_at).toLocaleString() }}
                </td>
                <td class="py-3 px-4">
                  <div class="font-medium">{{ log.user_name }}</div>
                  <div class="text-xs text-muted-foreground">{{ log.student_id || 'N/A' }} | {{ log.user_email }}</div>
                </td>
                <td class="py-3 px-4">
                  <span v-if="log.course">{{ log.course }} {{ log.year_level.replace(/[^0-9]/g, '') }}{{ log.section }}</span>
                  <span v-else class="text-muted-foreground italic text-xs">No profile data</span>
                </td>
                <td class="py-3 px-4">
                  <span :class="[
                    'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                    log.action === 'DELETED' ? 'bg-red-100 text-red-800 dark:bg-red-500/10 dark:text-red-400' : 'bg-blue-100 text-blue-800 dark:bg-blue-500/10 dark:text-blue-400'
                  ]">
                    {{ log.action }}
                  </span>
                </td>
                <td class="py-3 px-4 text-xs">
                  {{ log.description }}
                </td>
              </tr>
              <tr v-if="props.logs.data.length === 0">
                <td colspan="5" class="py-8 text-center text-muted-foreground">No activity logs found.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="props.logs.total > 0" class="mt-4 flex items-center justify-between">
          <div class="text-sm text-muted-foreground">
            Showing {{ props.logs.from }} to {{ props.logs.to }} of {{ props.logs.total }} logs
          </div>
          <nav class="inline-flex items-center gap-2">
            <button @click="goToPage(props.logs.current_page - 1)" :disabled="props.logs.current_page === 1" class="px-3 py-1 rounded-md text-sm border bg-card hover:bg-accent disabled:opacity-50">Previous</button>
            <button v-for="page in props.logs.last_page" :key="page" v-show="page === 1 || page === props.logs.last_page || Math.abs(page - props.logs.current_page) <= 1" @click="goToPage(page)" :class="['px-3 py-1 rounded-md text-sm border', page === props.logs.current_page ? 'bg-[#5A2D6F] text-white' : 'bg-card hover:bg-accent']">{{ page }}</button>
            <button @click="goToPage(props.logs.current_page + 1)" :disabled="props.logs.current_page === props.logs.last_page" class="px-3 py-1 rounded-md text-sm border bg-card hover:bg-accent disabled:opacity-50">Next</button>
          </nav>
        </div>
      </section>
    </div>
  </AppLayout>
</template>
