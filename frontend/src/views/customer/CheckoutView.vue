<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { storeToRefs } from 'pinia'
import AppButton from '@/components/ui/AppButton.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import SimulationBanner from '@/components/ui/SimulationBanner.vue'
import { useCheckoutStore } from '@/stores/checkout'
import { usePaymentMethodsStore } from '@/stores/paymentMethods'
import { formatMoney } from '@/utils/formatMoney'
import type { Product } from '@/types/api'

const route = useRoute()
const router = useRouter()
const checkout = useCheckoutStore()
const methods = usePaymentMethodsStore()
const { products, plans, loading, submitting, error } = storeToRefs(checkout)
const { defaultMethod } = storeToRefs(methods)

const selectedCount = ref<number | null>(null)

const product = computed<Product | undefined>(() =>
  products.value.find((item) => item.uuid === String(route.params.uuid)),
)

const selectedPlan = computed(() =>
  plans.value.find((plan) => plan.number_of_installments === selectedCount.value) ?? null,
)

onMounted(async () => {
  if (products.value.length === 0) {
    await checkout.loadCatalog()
  }
  await methods.load()
  const current = product.value
  if (current) {
    await checkout.loadPlans(current.price)
    selectedCount.value = plans.value[0]?.number_of_installments ?? null
  }
})

async function confirm(): Promise<void> {
  if (!product.value || !selectedCount.value || !defaultMethod.value) {
    return
  }
  const result = await checkout.checkout(product.value, selectedCount.value, defaultMethod.value.uuid)
  await router.push({ name: 'order-detail', params: { uuid: result.orderUuid } })
}
</script>

<template>
  <div class="mx-auto max-w-xl space-y-5">
    <SimulationBanner />
    <ErrorBanner v-if="error" :message="error" />
    <div v-if="loading && !product" class="h-40 animate-pulse rounded-2xl bg-slate-200" />
    <template v-else-if="product">
      <div>
        <p class="text-sm text-slate-500">{{ product.merchant?.name }}</p>
        <h1 class="text-2xl font-bold" data-testid="checkout-product">{{ product.name }}</h1>
        <p class="mt-2 text-xl font-semibold">{{ formatMoney(product.price, product.currency) }}</p>
      </div>

      <section>
        <h2 class="mb-3 font-semibold">Escolhe o plano</h2>
        <div class="grid gap-2">
          <button
            v-for="plan in plans"
            :key="plan.number_of_installments"
            type="button"
            class="rounded-2xl border px-4 py-3 text-left"
            :class="
              selectedCount === plan.number_of_installments
                ? 'border-slate-900 bg-slate-900 text-white'
                : 'border-slate-200 bg-white'
            "
            :data-testid="`plan-${plan.number_of_installments}`"
            @click="selectedCount = plan.number_of_installments"
          >
            <span class="font-semibold">{{ plan.number_of_installments }}×</span>
            de {{ formatMoney(plan.first_installment_amount, plan.currency) }}
            <span class="block text-sm opacity-80">
              restantes {{ formatMoney(plan.installment_amount, plan.currency) }}
            </span>
          </button>
        </div>
      </section>

      <p v-if="!defaultMethod" class="text-sm text-amber-800">
        Precisas de um cartão por omissão.
        <RouterLink class="underline" to="/payment-methods">Adicionar cartão</RouterLink>
      </p>
      <p v-else class="text-sm text-slate-600">
        Será cobrado no cartão •••• {{ defaultMethod.last_four }}. A 1.ª prestação é paga já.
      </p>

      <AppButton
        block
        :disabled="submitting || !selectedPlan || !defaultMethod"
        data-testid="checkout-confirm"
        @click="confirm"
      >
        {{ submitting ? 'A confirmar…' : 'Confirmar plano' }}
      </AppButton>
    </template>
    <p v-else class="text-sm text-slate-500">Produto não encontrado.</p>
  </div>
</template>
