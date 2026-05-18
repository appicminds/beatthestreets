import { computed, ref, watch } from 'vue'

const STORAGE_KEY = 'bts-cart'
const PROCESSING_FEE_RATE = 0.0648
const LEGACY_DEFAULT_ID = 'donation-bronze'

function loadItems() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY)
    if (!raw) return []
    const parsed = JSON.parse(raw)
    if (!Array.isArray(parsed)) return []
    // Drop seeded demo item from earlier versions
    if (
      parsed.length === 1 &&
      parsed[0]?.id === LEGACY_DEFAULT_ID &&
      parsed[0]?.price === 25
    ) {
      localStorage.setItem(STORAGE_KEY, '[]')
      return []
    }
    return parsed
  } catch {
    return []
  }
}

const items = ref(loadItems())

watch(
  items,
  (next) => {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(next))
  },
  { deep: true },
)

function formatMoney(amount) {
  return `$${amount.toFixed(2)}`
}

export function useCart() {
  const itemCount = computed(() =>
    items.value.reduce((sum, item) => sum + (item.quantity ?? 1), 0),
  )

  const isEmpty = computed(() => items.value.length === 0)

  const subtotal = computed(() =>
    items.value.reduce((sum, item) => sum + item.price * (item.quantity ?? 1), 0),
  )

  const processingFee = computed(() =>
    Math.round(subtotal.value * PROCESSING_FEE_RATE * 100) / 100,
  )

  const total = computed(() => subtotal.value + processingFee.value)

  function updateQuantity(id, delta) {
    const item = items.value.find((i) => i.id === id)
    if (!item) return
    const next = (item.quantity ?? 1) + delta
    if (next < 1) {
      removeItem(id)
      return
    }
    item.quantity = next
  }

  function removeItem(id) {
    items.value = items.value.filter((i) => i.id !== id)
  }

  function addItem(item) {
    const existing = items.value.find((i) => i.id === item.id)
    if (existing) {
      existing.quantity = (existing.quantity ?? 1) + (item.quantity ?? 1)
      return
    }
    items.value.push({ ...item, quantity: item.quantity ?? 1 })
  }

  /** Replace cart with a single donation (from donation modal). */
  function setDonation(item) {
    items.value = [{ ...item, quantity: 1 }]
  }

  function clearCart() {
    items.value = []
  }

  return {
    items,
    itemCount,
    isEmpty,
    subtotal,
    processingFee,
    total,
    formatMoney,
    updateQuantity,
    removeItem,
    addItem,
    setDonation,
    clearCart,
  }
}
