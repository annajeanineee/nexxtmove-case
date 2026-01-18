<template>
    <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 bg-gray-50 min-h-screen">

        <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-gray-900">Woningaanbod</h1>
                <p class="mt-1 text-sm text-gray-500">Beheer en bekijk het actuele aanbod.</p>
            </div>
            <div v-if="meta.total" class="inline-flex items-center px-3 py-1 rounded-full bg-white border border-gray-200 shadow-sm text-sm font-medium text-gray-700">
                {{ meta.total }} resultaten
            </div>
        </header>

        <section class="mb-8 rounded-xl border border-gray-200 bg-white shadow-sm p-5">
            <form @submit.prevent="applyFilters" class="grid grid-cols-1 gap-y-4 gap-x-4 sm:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <FormInput id="q" v-model="filters.q" label="Zoeken" placeholder="Zoek op straat, titel..." @input="debouncedApply" />
                </div>
                <div class="lg:col-span-2">
                    <FormInput id="city" v-model="filters.city" label="Plaats" placeholder="Bijv. Almelo" @input="debouncedApply" />
                </div>
                <div class="lg:col-span-2">
                    <FormSelect id="status" v-model="filters.status" label="Status" @change="applyFilters">
                        <option value="">Alle statussen</option>
                        <option v-for="(label, value) in STATUS_OPTIONS" :key="value" :value="value">{{ label }}</option>
                    </FormSelect>
                </div>
                <div class="grid grid-cols-2 gap-2 lg:col-span-4">
                    <FormInput id="min" v-model="filters.min_price" label="Min prijs" type="number" placeholder="€ 0" @input="debouncedApply" />
                    <FormInput id="max" v-model="filters.max_price" label="Max prijs" type="number" placeholder="€ max" @input="debouncedApply" />
                </div>

                <div class="flex items-center gap-3 lg:col-span-12 pt-2 border-t border-gray-100 mt-2">
                    <div class="flex-1"></div> <BaseButton type="button" variant="ghost" @click="resetFilters" class="text-gray-500 hover:text-gray-700">Filters wissen</BaseButton>
                    <BaseButton type="submit" variant="primary">Zoeken</BaseButton>
                </div>
            </form>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

            <div class="lg:col-span-2 flex flex-col gap-4">

                <div v-if="loading" class="space-y-4">
                    <div v-for="i in 5" :key="i" class="h-16 bg-gray-200 animate-pulse rounded-lg"></div>
                </div>

                <div v-else-if="error" class="rounded-lg bg-red-50 p-4 text-sm text-red-700 border border-red-200">
                    <strong class="font-medium">Er ging iets mis:</strong> {{ error }}
                </div>

                <div v-else class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <button @click="toggleSort('city')" class="flex items-center gap-1 hover:text-gray-700">
                                    Woning
                                    <span class="text-gray-400">
                                        <span v-if="filters.sort === 'city' && filters.dir === 'asc'">^</span>
                                        <span v-else-if="filters.sort === 'city' && filters.dir === 'desc'">v</span>
                                    </span>
                                </button>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <button @click="toggleSort('price_cents')" class="flex items-center gap-1 hover:text-gray-700 ml-auto">
                                    Prijs
                                    <span class="text-gray-400">
                                        <span v-if="filters.sort === 'price_cents' && filters.dir === 'asc'">^</span>
                                        <span v-else-if="filters.sort === 'price_cents' && filters.dir === 'desc'">v</span>
                                    </span>
                                </button>
                            </th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                        <tr
                            v-for="property in properties"
                            :key="property.id"
                            @click="openDetails(property.id)"
                            :class="['group cursor-pointer transition-colors hover:bg-blue-50/50', selected?.id === property.id ? 'bg-blue-50' : '']"
                        >
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex flex-col">
                                    <span class="text-sm font-medium text-gray-900 group-hover:text-blue-600 transition-colors">{{ property.title }}</span>
                                    <span class="text-xs text-gray-500">{{ property.address.city }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                          <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-gray-100 text-gray-800">
                            {{ STATUS_OPTIONS[property.status] }}
                          </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900 font-variant-numeric tabular-nums">
                                {{ property.price.formatted }}
                            </td>
                        </tr>
                        </tbody>
                    </table>

                    <div class="border-t border-gray-200 px-6 py-4 flex items-center justify-between">
                        <button @click="goTo(meta.current_page - 1)" :disabled="!meta.prev_page_url" class="text-sm text-gray-600 hover:text-gray-900 disabled:opacity-50">
                            &larr; Vorige
                        </button>
                        <span class="text-sm text-gray-500">Pagina {{ meta.current_page }} van {{ meta.last_page }}</span>
                        <button @click="goTo(meta.current_page + 1)" :disabled="!meta.next_page_url" class="text-sm text-gray-600 hover:text-gray-900 disabled:opacity-50">
                            Volgende &rarr;
                        </button>
                    </div>
                </div>
            </div>

            <aside class="hidden lg:block lg:col-span-1">
                <div class="sticky top-6 rounded-xl border border-gray-200 bg-white shadow-lg shadow-gray-200/50 p-6 transition-all">
                    <div v-if="!selected && !detailsLoading" class="text-center py-12 text-gray-500">
                        <p>Selecteer een woning om details te bekijken.</p>

                    </div>

                    <div v-else-if="detailsLoading" class="space-y-4 animate-pulse">
                        <div class="h-4 bg-gray-200 rounded w-3/4"></div>
                        <div class="h-32 bg-gray-200 rounded"></div>
                    </div>

                    <div v-else-if="selected" class="space-y-4">
                        <div class="border-b border-gray-100 pb-4">
                            <h2 class="text-xl font-bold text-gray-900">{{ selected.title }}</h2>
                            <p class="text-lg font-semibold text-blue-600 mt-1">{{ selected.price.formatted }}</p>
                        </div>

                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Locatie:</span>
                                <span class="text-gray-900 font-medium">{{ selected.address.city }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Status:</span>
                                <span class="font-medium bg-gray-100 text-gray-800">{{ STATUS_OPTIONS[selected.status] }}</span>
                            </div>
                        </div>

                        <div class="pt-4 text-sm text-gray-600 leading-relaxed">
                            {{ selected.description }}
                        </div>

                        <div class="pt-6">
                            <BaseButton class="w-full justify-center">Contact opnemen</BaseButton>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </main>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue'
import FormInput from '../components/FormInput.vue'
import FormSelect from '../components/FormSelect.vue'
import BaseButton from '../components/BaseButton.vue'

// Can be an endpoint for now hardcoded ;)
const STATUS_OPTIONS = {
    available: 'Beschikbaar',
    under_offer: 'Onder bod',
    sold: 'Verkocht',
}

const loading = ref(false)
const error = ref(null)
const detailsLoading = ref(false)
const detailsError = ref(null)
const properties = ref([])
const selected = ref(null)

const meta = reactive({
    current_page: 1,
    last_page: 1,
    next_page_url: null,
    prev_page_url: null,
    total: null,
})

const filters = reactive({
    q: '',
    city: '',
    status: '',
    min_price: null,
    max_price: null,
    sort: 'price_cents',
    dir: 'asc',
    per_page: 10,
    page: 1,
})

const DEFAULT_FILTERS = {
    q: '',
    city: '',
    status: '',
    min_price: null,
    max_price: null,
    sort: 'price_cents',
    dir: 'asc',
}

function buildQuery() {
    return new URLSearchParams(
        Object.entries(filters)
            .filter(([_, value]) => value !== null && value !== '' && value !== undefined)
            .map(([key, value]) => [key, String(value)])
    ).toString()
}

async function loadProperties() {
    loading.value = true
    error.value = null

    try {
        const response = await fetch(`/api/properties?${buildQuery()}`, {
            headers: { Accept: 'application/json' },
        })

        if (!response.ok) throw new Error(`HTTP ${response.status}`)

        const payload = await response.json()
        properties.value = payload.data ?? []
        Object.assign(meta, {
            current_page: payload.meta?.current_page ?? 1,
            last_page: payload.meta?.last_page ?? 1,
            next_page_url: payload.links?.next ?? null,
            prev_page_url: payload.links?.prev ?? null,
            total: payload.meta?.total ?? null,
        })
    } catch (e) {
        error.value = e?.message ?? 'Onbekende fout'
    } finally {
        loading.value = false
    }
}

async function openDetails(id) {
    detailsLoading.value = true
    detailsError.value = null
    selected.value = null

    try {
        const response = await fetch(`/api/properties/${id}`, {
            headers: { Accept: 'application/json' },
        })

        if (!response.ok) throw new Error(`HTTP ${response.status}`)

        const payload = await response.json()
        selected.value = payload.data || payload
    } catch (e) {
        detailsError.value = e?.message ?? 'Onbekende fout'
    } finally {
        detailsLoading.value = false
    }
}

function applyFilters() {
    filters.page = 1
    loadProperties()
}

function resetFilters() {
    Object.assign(filters, DEFAULT_FILTERS)
    selected.value = null
    loadProperties()
}

function goTo(page) {
    filters.page = page
    loadProperties()
}

function toggleSort(column) {
    if (filters.sort === column) {
        filters.dir = filters.dir === 'asc' ? 'desc' : 'asc'
    } else {
        filters.sort = column
        filters.dir = 'asc'
    }
    filters.page = 1
    loadProperties()
}

let debounceTimer = null
function debouncedApply() {
    clearTimeout(debounceTimer)
    debounceTimer = setTimeout(applyFilters, 250)
}

onMounted(loadProperties)
</script>
