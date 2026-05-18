import { eventsPageAssets as assets } from './eventsPageAssets.js'

export const eventsLocation = [
  'Inside the Mall, 8550 Somerville Road #15,',
  'Atholton 04509',
]

export const upcomingEvents = [
  {
    title: 'Game Night',
    description: ['Game on! Because winning is only half the', 'fun.'],
    date: 'April 10',
    time: '6:00 - 9:00 PM',
    location: eventsLocation,
    badge: 'Youth Program',
    image: assets.events.gameNight,
  },
  {
    title: 'MBK Ambassador Program',
    description: ['Focused on Post-Secondary Education and Training'],
    date: 'April 10',
    time: '6:00 - 9:00 PM',
    location: eventsLocation,
    badge: 'Youth Program',
    image: assets.events.mbkAmbassador,
  },
  {
    title: 'Girls Empowerment Camp',
    description: ['360-degree exposure to public safety career', 'options'],
    date: 'April 10',
    time: '6:00 - 9:00 PM',
    location: eventsLocation,
    badge: 'Youth Program',
    image: assets.events.girlsEmpowerment,
  },
  {
    title: 'Fatherhood Program',
    description: ['Empowering Black Fatherhood'],
    date: 'April 10',
    time: '6:00 - 9:00 PM',
    location: eventsLocation,
    badge: 'Family Support',
    image: assets.events.fatherhood,
  },
  {
    title: 'Training & Job Placement',
    description: ['Receive paid on-the-job training'],
    date: 'April 10',
    time: '6:00 - 9:00 PM',
    location: eventsLocation,
    badge: 'Career Training',
    image: assets.events.trainingJob,
  },
  {
    title: 'Free Medical Clinic',
    description: ['RotaCare Pittsburg at St. Vincent de Paul'],
    date: 'April 10',
    time: '6:00 - 9:00 PM',
    location: eventsLocation,
    badge: 'Health Services',
    image: assets.events.medicalClinic,
  },
]

/** Replace with real URLs when available — autoplays in the impact video popup */
const sampleImpactVideoUrl = 'https://www.youtube.com/watch?v=M7lc1UVf-VE'

export const impactVideos = [
  { title: 'Thank You Sponsors', image: assets.impact.thankYouSponsors, videoUrl: sampleImpactVideoUrl },
  { title: 'Community Outreach', image: assets.impact.communityOutreach, videoUrl: sampleImpactVideoUrl },
  { title: 'Family Programs', image: assets.impact.familyPrograms, videoUrl: sampleImpactVideoUrl },
  { title: 'Youth Activities', image: assets.impact.youthActivities, videoUrl: sampleImpactVideoUrl },
  { title: 'Educational Workshops', image: assets.impact.educationalWorkshops, videoUrl: sampleImpactVideoUrl },
  { title: 'Community Events', image: assets.impact.communityEvents, videoUrl: sampleImpactVideoUrl },
]

export const galleryItems = [
  { title: 'Health & Wellness Fair', image: assets.gallery.healthWellness },
  { title: 'Community Gathering', image: assets.gallery.communityGathering },
  { title: 'Youth Workshop', image: assets.gallery.youthWorkshop },
  { title: 'Food Distribution', image: assets.gallery.foodDistribution },
  { title: 'Team Volunteers', image: assets.gallery.teamVolunteers },
  { title: 'Community Support', image: assets.gallery.communitySupport },
  { title: 'Educational Session', image: assets.gallery.educationalSession },
  { title: 'Kids Activities', image: assets.gallery.kidsActivities },
  { title: 'Helping Families', image: assets.gallery.helpingFamilies },
  { title: 'Resource Fair', image: assets.gallery.resourceFair },
  { title: 'Senior Program', image: assets.gallery.seniorProgram },
  { title: 'Community Center', image: assets.gallery.communityCenter },
]
