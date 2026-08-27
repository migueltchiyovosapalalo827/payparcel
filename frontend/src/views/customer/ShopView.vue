<script setup lang="ts">
import { onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { storeToRefs } from 'pinia'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import { useCheckoutStore } from '@/stores/checkout'
import { formatMoney } from '@/utils/formatMoney'
import { slugify } from '@/utils/slugify'

const checkout = useCheckoutStore()
const { products, loading, error } = storeToRefs(checkout)

onMounted(() => {
  void checkout.loadCatalog()
})
</script>

<template>
  <div class="mx-auto max-w-3xl space-y-4">
    <div>
      <h1 class="text-2xl font-bold">Loja de demonstração</h1>
      <p class="text-sm text-slate-500">Escolhe um produto, simula o plano e confirma o pagamento sandbox.</p>
    </div>
    <ErrorBanner v-if="error" :message="error" retryable @retry="checkout.loadCatalog()" />
    <div v-if="loading && products.length === 0" class="h-40 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState v-else-if="products.length === 0" title="Catálogo vazio" />
    <ul v-else class="grid gap-3 sm:grid-cols-2" data-testid="shop-catalog">
      <li v-for="product in products" :key="product.uuid">
        <RouterLink
          :to="{ name: 'checkout', params: { uuid: product.uuid } }"
          class="block h-full rounded-2xl bg-white p-4 ring-1 ring-slate-200 hover:ring-slate-400"
          :data-testid="`product-${slugify(product.name)}`"
        >
          <p class="text-xs text-slate-500">{{ product.merchant?.name }}</p>
          <p class="mt-1 font-semibold">{{ product.name }}</p>
          <p class="mt-1 text-sm text-slate-600">{{ product.description }}</p>
          <p class="mt-3 text-lg font-bold">{{ formatMoney(product.price, product.currency) }}</p>
        </RouterLink>
      </li>
    </ul>
  </div>
</template>
