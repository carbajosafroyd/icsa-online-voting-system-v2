<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import Icon from '@/components/Icon.vue';
import { ref, onMounted, onUnmounted, watch } from 'vue';
import { createChart } from '@/composables/useChart';

interface Election {
    id: number;
    title: string;
}

interface FilterOptions {
    programs: string[];
    yearLevels: string[];
    sections: string[];
}

interface TurnoutRow {
    election_id: number;
    election_title: string;
    program: string;
    year_level: string;
    section: string;
    total_eligible: number;
    total_voted: number;
    turnout_percentage: number;
}

const props = defineProps<{
    elections: Election[];
    filters: FilterOptions;
    selectedFilters: {
        election_id: number | null;
        program: string | null;
        year_level: string | null;
        section: string | null;
    };
    stats: {
        totalEligible: number;
        totalVoted: number;
        overallTurnout: number;
    };
    turnoutData: TurnoutRow[];
    chartData: any;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/admin/dashboard',
    },
    {
        title: 'Analytics',
        href: '/admin/analytics',
    },
];

const selectedElection = ref(props.selectedFilters.election_id);
const selectedProgram = ref(props.selectedFilters.program || '');
const selectedYearLevel = ref(props.selectedFilters.year_level || '');
const selectedSection = ref(props.selectedFilters.section || '');

const isRefreshing = ref(false);
const lastUpdated = ref(new Date());
let refreshInterval: number | null = null;
let barChartInstance: any = null;

const applyFilters = () => {
    isRefreshing.value = true;
    router.get('/admin/analytics', {
        election_id: selectedElection.value,
        program: selectedProgram.value || null,
        year_level: selectedYearLevel.value || null,
        section: selectedSection.value || null,
    }, {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            isRefreshing.value = false;
            lastUpdated.value = new Date();
            updateChart();
        },
    });
};

const autoRefresh = () => {
    router.reload({
        only: ['stats', 'turnoutData', 'chartData'],
        onSuccess: () => {
            lastUpdated.value = new Date();
            updateChart();
        }
    });
};

const initChart = () => {
    const canvas = document.getElementById('turnoutChart') as HTMLCanvasElement;
    if (!canvas || !props.chartData) return;

    if (barChartInstance) {
        barChartInstance.destroy();
    }

    barChartInstance = createChart(canvas, {
        type: 'bar',
        data: props.chartData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: (context: any) => `${context.parsed.y}% Participation`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: (value: any) => value + '%'
                    }
                }
            }
        }
    });
};

const updateChart = () => {
    if (barChartInstance) {
        barChartInstance.destroy();
        barChartInstance = null;
    }
    setTimeout(initChart, 100);
};

onMounted(() => {
    setTimeout(initChart, 200);
    refreshInterval = window.setInterval(autoRefresh, 60000); // 1 minute
});

onUnmounted(() => {
    if (refreshInterval) clearInterval(refreshInterval);
    if (barChartInstance) barChartInstance.destroy();
});

watch([selectedElection, selectedProgram, selectedYearLevel, selectedSection], () => {
    applyFilters();
});
</script>

<template>
    <Head title="Voter Turnout Analytics" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Voter Turnout Analytics</h1>
                    <p class="text-muted-foreground mt-1 text-sm">Real-time participation metrics and demographic breakdown.</p>
                </div>
                <div class="flex items-center gap-2 text-sm text-muted-foreground">
                    <Icon v-if="isRefreshing" name="loader" class="h-4 w-4 animate-spin" />
                    <span>Last updated: {{ lastUpdated.toLocaleTimeString() }}</span>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="grid gap-4 md:grid-cols-4 rounded-xl border bg-card p-4 shadow-sm">
                <div class="space-y-1.5">
                    <label class="text-xs font-medium text-muted-foreground">Election</label>
                    <select v-model="selectedElection" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus:outline-none focus:ring-2 focus:ring-ring">
                        <option v-for="election in elections" :key="election.id" :value="election.id">
                            {{ election.title }}
                        </option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs font-medium text-muted-foreground">Program</label>
                    <select v-model="selectedProgram" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus:outline-none focus:ring-2 focus:ring-ring">
                        <option value="">All Programs</option>
                        <option v-for="program in filters.programs" :key="program" :value="program">
                            {{ program }}
                        </option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs font-medium text-muted-foreground">Year Level</label>
                    <select v-model="selectedYearLevel" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus:outline-none focus:ring-2 focus:ring-ring">
                        <option value="">All Years</option>
                        <option v-for="year in filters.yearLevels" :key="year" :value="year">
                            {{ year }}
                        </option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs font-medium text-muted-foreground">Section</label>
                    <select v-model="selectedSection" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus:outline-none focus:ring-2 focus:ring-ring">
                        <option value="">All Sections</option>
                        <option v-for="section in filters.sections" :key="section" :value="section">
                            {{ section }}
                        </option>
                    </select>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-xl border bg-card p-6 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="rounded-lg bg-blue-100 p-3 dark:bg-blue-900/30">
                            <Icon name="users" class="h-6 w-6 text-blue-600 dark:text-blue-400" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Eligible Voters</p>
                            <p class="text-2xl font-bold">{{ stats.totalEligible.toLocaleString() }}</p>
                        </div>
                    </div>
                </div>
                <div class="rounded-xl border bg-card p-6 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="rounded-lg bg-green-100 p-3 dark:bg-green-900/30">
                            <Icon name="checkCircle" class="h-6 w-6 text-green-600 dark:text-green-400" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Votes Cast</p>
                            <p class="text-2xl font-bold">{{ stats.totalVoted.toLocaleString() }}</p>
                        </div>
                    </div>
                </div>
                <div class="rounded-xl border bg-card p-6 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="rounded-lg bg-purple-100 p-3 dark:bg-purple-900/30">
                            <Icon name="trendingUp" class="h-6 w-6 text-purple-600 dark:text-purple-400" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Participation Rate</p>
                            <p class="text-2xl font-bold">{{ stats.overallTurnout }}%</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts and Table -->
            <div class="grid gap-6 lg:grid-cols-2">
                <!-- Chart -->
                <div class="rounded-xl border bg-card p-6 shadow-sm">
                    <h3 class="text-lg font-semibold mb-4">Turnout by Program</h3>
                    <div class="h-[300px]">
                        <canvas id="turnoutChart"></canvas>
                    </div>
                </div>

                <!-- Table -->
                <div class="rounded-xl border bg-card shadow-sm overflow-hidden">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold">Detailed Breakdown</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-muted/50 text-muted-foreground font-medium uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-3">Program</th>
                                    <th class="px-6 py-3">Year/Sec</th>
                                    <th class="px-6 py-3 text-right">Eligible</th>
                                    <th class="px-6 py-3 text-right">Voted</th>
                                    <th class="px-6 py-3 text-right">Turnout</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <tr v-for="(row, index) in turnoutData" :key="index" class="hover:bg-muted/30 transition-colors">
                                    <td class="px-6 py-4 font-medium">{{ row.program }}</td>
                                    <td class="px-6 py-4">{{ row.year_level }} - {{ row.section }}</td>
                                    <td class="px-6 py-4 text-right">{{ row.total_eligible }}</td>
                                    <td class="px-6 py-4 text-right">{{ row.total_voted }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex flex-col items-end gap-1">
                                            <span class="font-bold">{{ row.turnout_percentage }}%</span>
                                            <div class="w-20 h-1.5 bg-muted rounded-full overflow-hidden">
                                                <div 
                                                    class="h-full rounded-full transition-all duration-500"
                                                    :class="row.turnout_percentage > 75 ? 'bg-green-500' : row.turnout_percentage > 50 ? 'bg-yellow-500' : 'bg-red-500'"
                                                    :style="{ width: `${row.turnout_percentage}%` }"
                                                />
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="turnoutData.length === 0">
                                    <td colspan="5" class="px-6 py-12 text-center text-muted-foreground">
                                        No data available for the selected filters.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 1rem;
}
</style>
