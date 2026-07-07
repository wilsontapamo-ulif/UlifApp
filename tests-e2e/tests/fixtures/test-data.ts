export const TEST_USER = {
  email: process.env.TEST_USER_EMAIL || 'arielsanfo@gmail.com',
  password: process.env.TEST_USER_PASSWORD || 'ariel1',
  name: process.env.TEST_USER_NAME || 'Test User',
};

export const NEW_USER = {
  email: process.env.NEW_USER_EMAIL || `nouvel-utilisateur-${Date.now()}@ulif-app-test.com`,
  password: process.env.NEW_USER_PASSWORD || 'NouveauPass123!',
  confirmPassword: process.env.NEW_USER_PASSWORD || 'NouveauPass123!',
  phone: process.env.NEW_USER_PHONE || `69${Date.now().toString().slice(-7)}`,
};

export const URLS = {
  home: '/',
  login: '/fr/connexion/',
  register: '/fr/inscription/',
  dashboard: '/fr/u/dashboard',
  settings: '/fr/u/settings',
  courses: '/fr/u/courses',
};
