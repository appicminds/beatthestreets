import { assessments } from '@/data/assessmentConfig.js'

export const assessmentTabs = Object.values(assessments).map((item) => ({
  id: item.id,
  label: item.label,
  path: item.portalPath,
}))
