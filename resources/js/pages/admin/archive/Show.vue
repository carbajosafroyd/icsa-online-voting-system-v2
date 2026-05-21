<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import Icon from '@/components/Icon.vue';
import Modal from '@/components/Modal.vue';
import ModalTrigger from '@/components/ModalTrigger.vue';

interface Election {
    id: number;
    title: string;
    description: string;
    start_datetime: string;
    end_datetime: string;
}

interface VoteRecord {
    id: number;
    user: {
        voter_profile: {
            student_id: string;
        }
    };
    position: {
        name: string;
    };
    candidate: {
        user: {
            name: string;
        }
    };
    voted_at: string;
}

interface Standing {
    position: string;
    candidates: {
        name: string;
        votes: number;
    }[];
}

interface ArchivedElectionItem {
    id: number;
    title: string;
    end_datetime: string;
}

const props = defineProps<{
    election: Election;
    votes: {
        data: VoteRecord[];
        links: any[];
        current_page: number;
        last_page: number;
        total: number;
        from: number;
        to: number;
    };
    standings: Standing[];
    filters: {
        search: string;
    };
    archivedElections: ArchivedElectionItem[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Archive', href: '/admin/archive' },
    { title: props.election.title, href: `/admin/archive/${props.election.id}` },
];

const searchTerm = ref(props.filters.search || '');

let searchTimeout: ReturnType<typeof setTimeout> | null = null;

watch(searchTerm, (value) => {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        router.get(`/admin/archive/${props.election.id}`,
            { search: value || undefined },
            { preserveState: true, preserveScroll: true, replace: true }
        );
    }, 300);
});

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
};

const formatDateTime = (dateString: string) => {
    return new Date(dateString).toLocaleString('en-US', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const handleExport = () => {
    window.location.href = `/admin/archive/${props.election.id}/export`;
};

function goToPage(page: number) {
    if (page < 1 || page > props.votes.last_page) return;
    router.get(`/admin/archive/${props.election.id}`, {
        ...props.filters,
        page,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
}

const showElectionModal = ref(false);

function selectElection(election: ArchivedElectionItem) {
    router.get(`/admin/archive/${election.id}`, {}, {
        preserveState: false,
        preserveScroll: false,
    });
    showElectionModal.value = false;
}
</script>

<template>
    <Head :title="`Archive: ${election.title}`" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-3">
                        <Link href="/admin/archive" class="p-2 rounded-lg hover:bg-accent transition-colors">
                            <Icon name="arrowLeft" class="h-5 w-5 text-muted-foreground" />
                        </Link>
                        <h1 class="text-2xl sm:text-3xl font-semibold text-gray-800 dark:text-gray-100">
                            {{ election.title }}
                        </h1>
                        <span class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-400 dark:ring-amber-500/30">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-600 dark:bg-amber-400" />
                            Archived
                        </span>
                    </div>

                    <div class="flex items-center gap-2">
                        <ModalTrigger v-model="showElectionModal">
                            <button
                                class="inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-900 border border-slate-300 dark:border-gray-700 rounded-md shadow-sm hover:bg-gray-50 dark:hover:bg-gray-800 focus:ring-2 focus:ring-purple-800 transition-colors"
                            >
                                <Icon name="repeat" class="w-4 h-4" />
                                Change Election
                            </button>
                        </ModalTrigger>

                        <button
                            @click="handleExport"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-[#5A2D6F] hover:bg-[#4b255c] dark:bg-[#5A2D6F] dark:hover:bg-[#4b255c] text-white text-sm font-medium rounded-md transition-colors"
                        >
                            <Icon name="download" class="h-4 w-4" />
                            Export CSV
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between ml-12">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ election.description || 'No description provided' }}
                    </p>
                    <div class="flex items-center gap-4 text-xs text-muted-foreground">
                        <span class="flex items-center gap-1.5">
                            <Icon name="calendar" class="h-3.5 w-3.5" />
                            {{ formatDate(election.start_datetime) }} – {{ formatDate(election.end_datetime) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Stats Row -->
            <div class="grid gap-4 md:grid-cols-3 mb-6">
                <div class="group relative overflow-hidden rounded-xl border border-gray-200 dark:border-gray-500 p-6 transition-all duration-300 hover:shadow-xl hover:scale-[1.02] bg-gradient-to-br from-[rgba(57,0,68,0.1)] to-[rgba(100,30,110,0.1)] dark:from-[rgba(57,0,68,0.1)] dark:to-[rgba(100,30,110,0.1)]">
                    <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 -translate-y-8 rounded-full bg-gradient-to-br from-[rgba(57,0,68,0.05)] to-[rgba(100,30,110,0.05)]" />
                    <div class="relative">
                        <div class="flex items-center justify-between mb-4">
                            <div class="rounded-xl p-3 shadow-lg bg-[rgba(57,0,68,0.7)]" style="box-shadow: 0 5px 10px rgba(57, 0, 68, 0.9);">
                                <Icon name="checkCircle" class="h-6 w-6 text-white" />
                            </div>
                        </div>
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-[rgba(57,0,68,0.8)] dark:text-purple-200">Total Votes</p>
                            <p class="text-3xl font-bold text-[rgba(57,0,68,0.8)] dark:text-purple-100">{{ votes.total.toLocaleString() }}</p>
                            <p class="text-xs text-[rgba(57,0,68,0.8)] dark:text-purple-300">Vote records</p>
                        </div>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-xl border border-gray-200 dark:border-gray-500 p-6 transition-all duration-300 hover:shadow-xl hover:scale-[1.02] bg-gradient-to-br from-[rgba(173,88,161,0.3)] to-[rgba(200,120,185,0.3)] dark:from-[rgba(173,88,161,0.3)] dark:to-[rgba(200,120,185,0.3)]">
                    <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 -translate-y-8 rounded-full bg-gradient-to-br from-[rgba(173,88,161,0.1)] to-[rgba(200,120,185,0.1)]" />
                    <div class="relative">
                        <div class="flex items-center justify-between mb-4">
                            <div class="rounded-xl p-3 shadow-lg bg-[rgba(173,88,161,0.7)]" style="box-shadow: 0 5px 10px rgba(173, 88, 161, 1);">
                                <Icon name="briefcase" class="h-6 w-6 text-white" />
                            </div>
                        </div>
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-[rgba(173,88,161,2)] dark:text-purple-200">Positions</p>
                            <p class="text-3xl font-bold text-[rgba(173,88,161,2)] dark:text-purple-100">{{ standings.length }}</p>
                            <p class="text-xs text-[rgba(173,88,161,2)] dark:text-purple-300">Contested positions</p>
                        </div>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-xl border border-gray-200 dark:border-gray-500 p-6 transition-all duration-300 hover:shadow-xl hover:scale-[1.02] bg-gradient-to-br from-[rgba(159,84,15,0.3)] to-[rgba(185,115,45,0.6)] dark:from-[rgba(159,84,15,0.3)] dark:to-[rgba(185,115,45,0.6)]">
                    <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 -translate-y-8 rounded-full bg-gradient-to-br from-[rgba(159,84,15,0.1)] to-[rgba(185,115,45,0.1)]" />
                    <div class="relative">
                        <div class="flex items-center justify-between mb-4">
                            <div class="rounded-xl p-3 shadow-lg bg-[rgba(159,84,15,0.7)]" style="box-shadow: 0 5px 10px rgba(159, 84, 15, 1);">
                                <Icon name="users" class="h-6 w-6 text-white" />
                            </div>
                        </div>
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-[rgba(159,84,15,2)] dark:text-purple-200">Candidates</p>
                            <p class="text-3xl font-bold text-[rgba(159,84,15,2)] dark:text-purple-100">{{ standings.reduce((sum, s) => sum + s.candidates.length, 0) }}</p>
                            <p class="text-xs text-[rgba(159,84,15,2)] dark:text-purple-300">Total participants</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                <!-- Vote Records Table (Primary — 2 columns) -->
                <div class="lg:col-span-2">
                    <section class="bg-card rounded-xl shadow-md border">
                        <!-- Table Header / Search -->
                        <div class="p-4 border-b flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Vote Records</h2>
                                <p class="text-xs text-muted-foreground">Showing {{ votes.from ?? 0 }} to {{ votes.to ?? 0 }} of {{ votes.total }} records</p>
                            </div>
                            <div class="flex items-center flex-1 max-w-xs bg-muted/50 rounded-lg px-3 py-2 gap-2">
                                <Icon name="search" class="h-4 w-4 text-muted-foreground" />
                                <input
                                    v-model="searchTerm"
                                    type="search"
                                    placeholder="Search by Student ID..."
                                    class="bg-transparent w-full text-sm focus:outline-none"
                                />
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-border">
                                <thead>
                                    <tr class="text-left text-sm text-muted-foreground">
                                        <th class="py-3 px-4 font-semibold">Student ID</th>
                                        <th class="py-3 px-4 font-semibold">Position</th>
                                        <th class="py-3 px-4 font-semibold">Candidate</th>
                                        <th class="py-3 px-4 font-semibold text-right">Voted At</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border text-sm">
                                    <tr
                                        v-for="vote in votes.data"
                                        :key="vote.id"
                                        class="hover:bg-muted/50 transition"
                                    >
                                        <td class="py-3 px-4 font-medium">
                                            {{ vote.user?.voter_profile?.student_id || 'N/A' }}
                                        </td>
                                        <td class="py-3 px-4 text-muted-foreground">
                                            {{ vote.position?.name }}
                                        </td>
                                        <td class="py-3 px-4">
                                            {{ vote.candidate?.user?.name }}
                                        </td>
                                        <td class="py-3 px-4 text-right text-xs text-muted-foreground">
                                            {{ formatDateTime(vote.voted_at) }}
                                        </td>
                                    </tr>
                                    <tr v-if="votes.data.length === 0">
                                        <td colspan="4" class="py-12 text-center text-muted-foreground">
                                            No vote records found.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="p-4 border-t flex items-center justify-between">
                            <div class="text-sm text-muted-foreground">
                                Page {{ votes.current_page }} of {{ votes.last_page }}
                            </div>
                            <nav class="inline-flex items-center gap-2" role="navigation" aria-label="Pagination">
                                <button
                                    @click="goToPage(votes.current_page - 1)"
                                    :disabled="votes.current_page === 1"
                                    type="button"
                                    class="px-3 py-1 rounded-md text-sm border bg-card hover:bg-accent disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    Previous
                                </button>

                                <button
                                    v-for="page in votes.last_page"
                                    :key="page"
                                    v-show="page === 1 || page === votes.last_page || Math.abs(page - votes.current_page) <= 1"
                                    @click="goToPage(page)"
                                    :class="[
                                        'px-3 py-1 rounded-md text-sm border',
                                        page === votes.current_page
                                            ? 'bg-[#5A2D6F] text-white'
                                            : 'bg-card hover:bg-accent'
                                    ]"
                                >
                                    {{ page }}
                                </button>

                                <button
                                    @click="goToPage(votes.current_page + 1)"
                                    :disabled="votes.current_page === votes.last_page"
                                    type="button"
                                    class="px-3 py-1 rounded-md text-sm border bg-card hover:bg-accent disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    Next
                                </button>
                            </nav>
                        </div>
                    </section>
                </div>

                <!-- Results Sidebar -->
                <div class="space-y-6">
                    <div class="rounded-xl border bg-card p-6">
                        <div class="mb-4">
                            <h3 class="text-lg font-semibold">Final Results</h3>
                            <p class="text-sm text-muted-foreground">Certified election standings</p>
                        </div>

                        <div v-if="standings.length === 0" class="flex flex-col items-center justify-center py-8">
                            <div class="rounded-full bg-muted p-3 mb-3">
                                <Icon name="barChart2" class="h-6 w-6 text-muted-foreground" />
                            </div>
                            <p class="text-sm text-muted-foreground text-center">No standings data available</p>
                        </div>

                        <div v-else class="space-y-6">
                            <div v-for="standing in standings" :key="standing.position">
                                <!-- Position Header -->
                                <div class="px-3 py-2 bg-gray-50 dark:bg-purple-900/30 border-b border-gray-200 dark:border-purple-800/50 rounded-t-lg">
                                    <h4 class="text-xs font-bold text-gray-900 dark:text-purple-100 uppercase">{{ standing.position }}</h4>
                                </div>

                                <!-- Candidates -->
                                <div class="divide-y divide-border">
                                    <div
                                        v-for="(candidate, index) in standing.candidates"
                                        :key="candidate.name"
                                        class="relative overflow-hidden"
                                        :class="index === 0 ? 'hover:bg-purple-50 dark:hover:bg-purple-900/20' : 'hover:bg-muted/50'"
                                    >
                                        <!-- Progress bar background -->
                                        <div class="absolute inset-0 flex items-center" v-if="standing.candidates[0]?.votes > 0">
                                            <div
                                                :class="[
                                                    'h-full transition-all duration-500',
                                                    index === 0 ? 'bg-purple-100 dark:bg-purple-800/40' : 'bg-gray-100 dark:bg-purple-900/20'
                                                ]"
                                                :style="{ width: Math.round((candidate.votes / standing.candidates[0].votes) * 100) + '%' }"
                                            ></div>
                                        </div>

                                        <div class="relative flex items-center">
                                            <div
                                                :class="[
                                                    'flex-shrink-0 w-8 h-10 flex items-center justify-center font-bold text-sm',
                                                    index === 0 ? 'bg-purple-800 dark:bg-purple-700 text-white' : 'bg-gray-200 dark:bg-purple-900/50 text-gray-600 dark:text-purple-200'
                                                ]"
                                            >
                                                {{ index + 1 }}
                                            </div>
                                            <div class="flex-1 px-3 py-2">
                                                <span class="text-sm font-medium" :class="index === 0 ? 'text-gray-900 dark:text-purple-100' : 'text-muted-foreground'">
                                                    {{ candidate.name }}
                                                </span>
                                            </div>
                                            <div class="flex-shrink-0 px-3 py-2">
                                                <span class="text-sm font-bold" :class="index === 0 ? 'text-gray-900 dark:text-purple-100' : 'text-muted-foreground'">
                                                    {{ candidate.votes }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>

    <!-- Election Selector Modal -->
    <Modal v-model="showElectionModal">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Select Archived Election</h2>
                <button
                    @click="showElectionModal = false"
                    class="p-1 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800"
                >
                    <Icon name="x" class="w-5 h-5 text-gray-500" />
                </button>
            </div>

            <div class="space-y-2 max-h-96 overflow-y-auto">
                <button
                    v-for="el in archivedElections"
                    :key="el.id"
                    @click="selectElection(el)"
                    :class="[
                        'w-full text-left p-4 rounded-lg border transition-colors',
                        el.id === election.id
                            ? 'border-purple-300 bg-purple-50 dark:border-purple-700 dark:bg-purple-900/20'
                            : 'border-gray-200 dark:border-gray-800 hover:border-gray-300 dark:hover:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800/50'
                    ]"
                >
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <h3 class="font-medium text-gray-900 dark:text-gray-100">{{ el.title }}</h3>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400 rounded">
                                    Archived
                                </span>
                            </div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Ended {{ formatDate(el.end_datetime) }}</p>
                        </div>
                        <Icon
                            v-if="el.id === election.id"
                            name="checkCircle"
                            class="w-5 h-5 text-purple-600 dark:text-purple-400 flex-shrink-0"
                        />
                    </div>
                </button>

                <div v-if="archivedElections.length === 0" class="text-center py-8">
                    <p class="text-sm text-gray-500 dark:text-gray-400">No archived elections found</p>
                </div>
            </div>
        </div>
    </Modal>
</template>
