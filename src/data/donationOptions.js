/** Donation modal tiers and frequency options — Figma node 64:12491 */

export const donationFrequencies = [
  { id: 'one-time', label: 'One Time' },
  { id: 'monthly', label: 'Monthly' },
  { id: 'quarterly', label: 'Quarterly' },
  { id: 'annually', label: 'Annually' },
]

export const donationTiers = [
  { amount: 25, label: 'Two words: Endless gratitude.', level: 'Bronze' },
  { amount: 50, label: 'Silver', level: 'Silver' },
  { amount: 100, label: 'Gold', level: 'Gold' },
  { amount: 250, label: 'Platinum', level: 'Platinum' },
  { amount: 500, label: 'Diamond', level: 'Diamond' },
  { amount: 1000, label: 'Philanthropist', level: 'Philanthropist' },
]

export function frequencyLabel(id) {
  return donationFrequencies.find((f) => f.id === id)?.label ?? 'One Time'
}

export function tierForAmount(amount) {
  return donationTiers.find((t) => t.amount === amount) ?? null
}
