<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import Icon from '@/components/Icon.vue';

interface ArchivedElection {
    id: number;
    title: string;
    description: string;
    start_datetime: string;
    end_datetime: string;
    positions_count: number;
    candidates_count: number;
    total_votes: number;
    unique_voters: number;
}

const props = defineProps<{
    elections: ArchivedElection[];
}>();

const searchQuery = ref('');
const sortBy = ref('newest');
const sortDropdownOpen = ref(false);

const sortOptions = [
    { value: 'newest', label: 'Newest First' },
    { value: 'oldest', label: 'Oldest First' },
    { value: 'most_votes', label: 'Most Votes' },
];

function selectSortOption(option: { value: string; label: string }) {
    sortBy.value = option.value;
    sortDropdownOpen.value = false;
}

function toggleSortDropdown() {
    sortDropdownOpen.value = !sortDropdownOpen.value;
}

const filteredElections = computed(() => {
    let results = [...props.elections];

    // Filter
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        results = results.filter(e =>
            e.title.toLowerCase().includes(query) ||
            (e.description && e.description.toLowerCase().includes(query))
        );
    }

    // Sort
    if (sortBy.value === 'oldest') {
        results.sort((a, b) => new Date(a.end_datetime).getTime() - new Date(b.end_datetime).getTime());
    } else if (sortBy.value === 'most_votes') {
        results.sort((a, b) => b.total_votes - a.total_votes);
    } else {
        results.sort((a, b) => new Date(b.end_datetime).getTime() - new Date(a.end_datetime).getTime());
    }

    return results;
});

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Archive', href: '/admin/archive' },
];

const totalVotes = computed(() =>
    props.elections.reduce((acc, curr) => acc + curr.total_votes, 0)
);

const totalVoters = computed(() =>
    props.elections.reduce((acc, curr) => acc + curr.unique_voters, 0)
);

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
};

const formatDateRange = (start: string, end: string) => {
    return `${formatDate(start)} – ${formatDate(end)}`;
};
</script>

<template>
    <Head title="Election Archive" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-semibold text-gray-800 dark:text-gray-100">Election Archive</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Browse and access records of past elections.</p>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid gap-4 md:grid-cols-3 mb-6">
                <!-- Total Archived -->
                <div class="group relative overflow-hidden rounded-xl border border-gray-200 dark:border-gray-500 p-6 transition-all duration-300 hover:shadow-xl hover:scale-[1.02] bg-gradient-to-br from-[rgba(57,0,68,0.1)] to-[rgba(100,30,110,0.1)] dark:from-[rgba(57,0,68,0.1)] dark:to-[rgba(100,30,110,0.1)]">
                    <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 -translate-y-8 rounded-full bg-gradient-to-br from-[rgba(57,0,68,0.05)] to-[rgba(100,30,110,0.05)]" />
                    <div class="relative">
                        <div class="flex items-center justify-between mb-4">
                            <div class="rounded-xl p-3 shadow-lg bg-[rgba(57,0,68,0.7)]" style="box-shadow: 0 5px 10px rgba(57, 0, 68, 0.9);">
                                <Icon name="archive" class="h-6 w-6 text-white" />
                            </div>
                        </div>
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-[rgba(57,0,68,0.8)] dark:text-purple-200">Total Archived</p>
                            <p class="text-3xl font-bold text-[rgba(57,0,68,0.8)] dark:text-purple-100">{{ elections.length }}</p>
                            <p class="text-xs text-[rgba(57,0,68,0.8)] dark:text-purple-300">Elections</p>
                        </div>
                    </div>
                </div>

                <!-- Total Votes -->
                <div class="group relative overflow-hidden rounded-xl border border-gray-200 dark:border-gray-500 p-6 transition-all duration-300 hover:shadow-xl hover:scale-[1.02] bg-gradient-to-br from-[rgba(173,88,161,0.3)] to-[rgba(200,120,185,0.3)] dark:from-[rgba(173,88,161,0.3)] dark:to-[rgba(200,120,185,0.3)]">
                    <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 -translate-y-8 rounded-full bg-gradient-to-br from-[rgba(173,88,161,0.1)] to-[rgba(200,120,185,0.1)]" />
                    <div class="relative">
                        <div class="flex items-center justify-between mb-4">
                            <div class="rounded-xl p-3 shadow-lg bg-[rgba(173,88,161,0.7)]" style="box-shadow: 0 5px 10px rgba(173, 88, 161, 1);">
                                <Icon name="checkCircle" class="h-6 w-6 text-white" />
                            </div>
                        </div>
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-[rgba(173,88,161,2)] dark:text-purple-200">Total Votes Cast</p>
                            <p class="text-3xl font-bold text-[rgba(173,88,161,2)] dark:text-purple-100">{{ totalVotes.toLocaleString() }}</p>
                            <p class="text-xs text-[rgba(173,88,161,2)] dark:text-purple-300">Across all archived elections</p>
                        </div>
                    </div>
                </div>

                <!-- Total Unique Voters -->
                <div class="group relative overflow-hidden rounded-xl border border-gray-200 dark:border-gray-500 p-6 transition-all duration-300 hover:shadow-xl hover:scale-[1.02] bg-gradient-to-br from-[rgba(159,84,15,0.3)] to-[rgba(185,115,45,0.6)] dark:from-[rgba(159,84,15,0.3)] dark:to-[rgba(185,115,45,0.6)]">
                    <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 -translate-y-8 rounded-full bg-gradient-to-br from-[rgba(159,84,15,0.1)] to-[rgba(185,115,45,0.1)]" />
                    <div class="relative">
                        <div class="flex items-center justify-between mb-4">
                            <div class="rounded-xl p-3 shadow-lg bg-[rgba(159,84,15,0.7)]" style="box-shadow: 0 5px 10px rgba(159, 84, 15, 1);">
                                <Icon name="users" class="h-6 w-6 text-white" />
                            </div>
                        </div>
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-[rgba(159,84,15,2)] dark:text-purple-200">Total Voters</p>
                            <p class="text-3xl font-bold text-[rgba(159,84,15,2)] dark:text-purple-100">{{ totalVoters.toLocaleString() }}</p>
                            <p class="text-xs text-[rgba(159,84,15,2)] dark:text-purple-300">Unique participants</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search & Sort -->
            <section class="bg-card rounded-xl shadow-sm p-4 mb-6 border">
                <div class="flex flex-col md:flex-row md:items-center gap-4">
                    <div class="flex items-center flex-1 bg-muted/50 rounded-lg px-3 py-2 gap-2">
                        <Icon name="search" class="h-5 w-5 text-muted-foreground" />
                        <input
                            v-model="searchQuery"
                            type="search"
                            placeholder="Search archived elections by title or description..."
                            class="bg-transparent w-full text-sm focus:outline-none"
                        />
                    </div>

                    <div class="flex gap-2 items-center">
                        <div class="relative">
                            <button
                                type="button"
                                @click.stop="toggleSortDropdown()"
                                class="w-full flex items-center justify-between px-4 py-2 rounded-xl border border-slate-300 dark:border-purple-700 bg-white dark:bg-purple-950/40 dark:text-purple-100 text-left shadow-sm focus:ring-2 focus:ring-purple-800 text-sm"
                                style="min-width: 10rem;"
                            >
                                <span>{{ sortOptions.find(o => o.value === sortBy)?.label ?? 'Newest First' }}</span>
                                <svg class="w-4 h-4 text-slate-600 dark:text-purple-300 transition-transform duration-200" :class="{ 'rotate-180': sortDropdownOpen }" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div v-if="sortDropdownOpen" class="absolute z-50 mt-2 w-44 rounded-xl border-2 border-purple-800 dark:border-purple-600 bg-white dark:bg-purple-900 shadow-xl overflow-hidden">
                                <div v-for="opt in sortOptions" :key="opt.value" @click="selectSortOption(opt)" class="px-4 py-2 cursor-pointer hover:bg-purple-100 dark:hover:bg-purple-800 dark:text-purple-100 text-sm">
                                    {{ opt.label }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Empty State -->
            <div v-if="filteredElections.length === 0" class="flex flex-col items-center justify-center p-12 border rounded-xl bg-card">
                <div class="rounded-full bg-muted p-6 mb-4">
                    <Icon name="archive" class="h-12 w-12 text-muted-foreground" />
                </div>
                <h3 class="text-lg font-semibold mb-2">No archived elections found</h3>
                <p class="text-sm text-muted-foreground text-center max-w-xs">
                    {{ searchQuery ? 'No results match your search. Try a different query.' : 'Elections will appear here once they are archived.' }}
                </p>
            </div>

            <!-- Elections List -->
            <div v-else class="space-y-4">
                <div
                    v-for="election in filteredElections"
                    :key="election.id"
                    class="group rounded-xl border p-6 transition-all duration-300 bg-card hover:shadow-lg hover:border-primary/50"
                >
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                                    {{ election.title }}
                                </h3>
                                <span class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-400 dark:ring-amber-500/30">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-600 dark:bg-amber-400" />
                                    Archived
                                </span>
                            </div>
                            <p class="text-sm text-muted-foreground mb-4">{{ election.description || 'No description provided' }}</p>

                            <!-- Metrics Grid -->
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                                <div class="flex items-center gap-2 text-sm">
                                    <Icon name="calendar" class="h-4 w-4 text-muted-foreground flex-shrink-0" />
                                    <div class="min-w-0">
                                        <p class="text-xs text-muted-foreground">Duration</p>
                                        <p class="font-medium text-xs truncate">{{ formatDateRange(election.start_datetime, election.end_datetime) }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 text-sm">
                                    <Icon name="checkCircle" class="h-4 w-4 text-muted-foreground flex-shrink-0" />
                                    <div class="min-w-0">
                                        <p class="text-xs text-muted-foreground">Total Votes</p>
                                        <p class="font-medium text-xs">{{ election.total_votes.toLocaleString() }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 text-sm">
                                    <Icon name="briefcase" class="h-4 w-4 text-muted-foreground flex-shrink-0" />
                                    <div class="min-w-0">
                                        <p class="text-xs text-muted-foreground">Positions</p>
                                        <p class="font-medium text-xs">{{ election.positions_count }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 text-sm">
                                    <Icon name="userCheck" class="h-4 w-4 text-muted-foreground flex-shrink-0" />
                                    <div class="min-w-0">
                                        <p class="text-xs text-muted-foreground">Candidates</p>
                                        <p class="font-medium text-xs">{{ election.candidates_count }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-2 pt-4 border-t">
                        <Link :href="`/admin/archive/${election.id}`" class="flex-1">
                            <button
                                class="w-full inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-medium bg-[#5A2D6F] hover:bg-[#4b255c] text-white transition-colors"
                            >
                                <Icon name="eye" class="h-4 w-4" />
                                View Details
                            </button>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
