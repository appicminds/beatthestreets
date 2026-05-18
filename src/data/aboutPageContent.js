import { aboutPageAssets as assets } from './aboutPageAssets.js'
import { lifeSkillProgramIntro, lifeSkillSupportServices } from './lifeSkillsProgramContent.js'

export const introNaics = [
  {
    code: '611710 Educational Support Services',
    description:
      'Establishments primarily engaged in providing non-instructional services that support educational processes or systems.',
  },
  {
    code: '624310 Vocational Rehabilitation Services',
    description:
      'Establishments primarily engaged in providing vocational rehabilitation or habilitation services, such as job counseling, job training and work experience to unemployed and underemployed persons, persons with disabilities, and persons who have a job market disadvantage because of lack of education, job skill, or experience.',
  },
]

export const servicesWorkshopsParagraphs = [
  'Our services and workshops provide educational, employment, and life skill services to at-risk youth and young adults ages 11-29 and to children of incarcerated parents across the east bay with an emphasis in Antioch, at no charge.',
  'We hope to encourage young adults to pursue their passions and fulfill their potential with the support we supply to them. Our center has computer access for research, assignment completion, resume writing, and job searches.',
]

export const volunteerCallouts = [
  {
    variant: 'blue',
    text: 'If you are looking to volunteer, then please fill out the "Volunteer Application" link below, please try to be specific in answering the questions so we can best match you with the work.',
  },
  {
    variant: 'yellow',
    text: 'If you are seeking to complete Community Service hours, please do the same by filling out the application, you will NOT be matched with our clients; however, you can be added to our wait list such as creating a vision board, a resume, practicing interview, financial literacy in understanding how to manage your finances and credit score, etc.',
  },
]

export const teamMembers = [
  { name: 'Tracy Tate', role: 'Founder & President', photo: assets.team.tracy, headerBg: '#bae7ff' },
  { name: 'Abiola Asharobi', role: 'Director', photo: assets.team.abiola, headerBg: '#ffd1c7' },
  { name: 'Veronica Davis', role: 'Secretary', photo: assets.team.veronica, headerBg: '#ffe3b9' },
  { name: 'Victoria Thomas', role: 'Treasurer', photo: assets.team.victoria, headerBg: '#f5d7ff' },
  { name: 'Malik Ashorobi', role: 'Executive Director', photo: assets.team.malik, headerBg: '#d8ffe3' },
  { name: 'Jay Ashcraft', role: 'Volunteer Family & Individual Mentor', photo: assets.team.jay, headerBg: '#d1cfff' },
  { name: 'Tyra Brantley', role: 'Executive Assistant', photo: assets.team.tyra, headerBg: '#f1ffcf' },
  { name: 'Kimberly Cox', role: 'Success Coach/Outreach Coordinator', photo: assets.team.kimberly, headerBg: '#d1dfff' },
]

export const resourceImages = assets.resources

export const lifeSkillsSection = {
  title: 'Life Skill Program',
  intro: lifeSkillProgramIntro,
  services: lifeSkillSupportServices,
  image: assets.lifeSkillsImage,
}

export const videoSpotlightUrl = 'https://www.youtube.com'
