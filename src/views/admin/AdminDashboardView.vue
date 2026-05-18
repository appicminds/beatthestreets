<template>
  <div class="min-h-screen flex bg-[#f6f7f9]">
    <aside class="hidden lg:flex w-64 flex-col bg-white border-r border-[#e5e7eb]">
      <div class="h-20 flex items-center px-4 border-b border-[#e5e7eb]">
        <img
          :src="siteAssets.logo"
          alt="Beat the Streets"
          class="h-12 w-auto"
        />
      </div>
      <nav class="p-4 space-y-1">
        <a
          v-for="item in navItems"
          :key="item.label"
          href="#"
          class="flex items-center justify-between rounded-lg px-3 py-2 text-sm"
          :class="item.active ? 'bg-primary/10 text-primary font-medium' : 'text-[#475569] hover:bg-gray-50'"
        >
          {{ item.label }}
          <span
            v-if="item.badge"
            class="rounded bg-primary text-white text-[10px] px-1.5 py-0.5"
          >{{ item.badge }}</span>
        </a>
      </nav>
    </aside>

    <div class="flex-1 min-w-0">
      <header class="h-20 bg-white border-b border-[#e5e7eb] flex items-center justify-end px-6 gap-4">
        <div class="flex items-center gap-3">
          <img
            :src="siteAssets.portal.defaultAvatar"
            :alt="`${displayName} profile photo`"
            class="size-9 rounded-full object-cover"
          />
          <div class="text-sm">
            <p class="font-medium text-[#0a0d14]">{{ displayName }}</p>
            <p class="text-[#525866]">{{ user?.email }}</p>
          </div>
        </div>
      </header>

      <main class="p-6 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
          <div>
            <h1 class="text-2xl font-semibold text-[#121212]">Insights Dashboard</h1>
            <p class="text-sm text-[#64748b] mt-1">
              Executive summary across assessments, careers and team culture.
            </p>
          </div>
          <div class="flex gap-2">
            <select class="h-9 rounded-lg border border-[#e5e7eb] bg-white px-3 text-sm">
              <option>Last 30 days</option>
              <option>Last 90 days</option>
            </select>
            <button
              type="button"
              class="h-9 rounded-lg border border-[#e5e7eb] bg-white px-4 text-sm hover:bg-gray-50"
            >
              Export PDF
            </button>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <article
            v-for="stat in stats"
            :key="stat.label"
            class="rounded-xl border border-[#e5e7eb] bg-white p-5"
          >
            <p class="text-sm text-[#64748b]">{{ stat.label }}</p>
            <p class="mt-2 text-3xl font-semibold text-[#121212]">{{ stat.value }}</p>
            <p class="mt-2 text-xs text-emerald-600">{{ stat.change }} vs previous period</p>
          </article>
        </div>

        <section class="rounded-xl border border-[#e5e7eb] bg-white p-6">
          <h2 class="font-semibold text-[#121212]">Assessment Overview</h2>
          <p class="text-sm text-[#64748b] mt-1 mb-6">Completion rates across program participants</p>
          <div class="space-y-4">
            <div v-for="row in overview" :key="row.name">
              <div class="flex justify-between text-sm mb-1">
                <span>{{ row.name }}</span>
                <span class="font-medium">{{ row.percent }}%</span>
              </div>
              <div class="h-2 rounded-full bg-[#eff1f3]">
                <div class="h-full rounded-full bg-primary" :style="{ width: `${row.percent}%` }" />
              </div>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>
</template>

<script setup>
import { useAuth } from '@/composables/useAuth.js'
import { siteAssets } from '@/data/siteAssets.js'

const { user, displayName } = useAuth()

const navItems = [
  { label: 'Overview', active: false },
  { label: 'Participants', active: false },
  { label: 'Programs', active: false },
  { label: 'Dashboard', active: true, badge: '2' },
  { label: 'Reports', active: false },
  { label: 'Settings', active: false },
]

const stats = [
  { label: 'Completed', value: '1,284', change: '+12.4%' },
  { label: 'In Progress', value: '342', change: '+4.2%' },
  { label: 'Avg. Score', value: '78%', change: '+2.1%' },
]

const overview = [
  { name: 'Learning Style', percent: 86 },
  { name: 'Careers', percent: 72 },
  { name: 'Health', percent: 64 },
  { name: 'Big Five', percent: 58 },
]
</script>
