import { StyleSheet } from 'react-native'

export const loginStyles = StyleSheet.create({
  // Containers
  container: {
    flex: 1,
  },
  scrollContent: {
    flexGrow: 1,
    paddingHorizontal: 20,
    paddingVertical: 16,
  },
  keyboardAvoidingView: {
    flex: 1,
  },

  // Logo Section
  logoContainer: {
    marginTop: 50,
    marginBottom: 40,
    alignItems: 'center',
  },
  spotifyLogo: {
    width: 70,
    height: 70,
    borderRadius: 14,
    backgroundColor: '#1DB954',
    justifyContent: 'center',
    alignItems: 'center',
    marginBottom: 28,
    shadowColor: '#1DB954',
    shadowOffset: { width: 0, height: 8 },
    shadowOpacity: 0.3,
    shadowRadius: 12,
    elevation: 8,
  },
  logoText: {
    fontSize: 32,
    fontWeight: '900',
    color: '#fff',
  },
  appName: {
    fontSize: 28,
    fontWeight: '900',
    letterSpacing: -0.5,
  },

  // Hero Section
  heroSection: {
    marginBottom: 48,
  },
  title: {
    fontSize: 42,
    fontWeight: '900',
    letterSpacing: -0.8,
    lineHeight: 48,
  },
  subtitle: {
    marginTop: 12,
    fontSize: 15,
    opacity: 0.7,
    lineHeight: 22,
    letterSpacing: 0.2,
  },

  // Form Section
  formContainer: {
    marginBottom: 32,
    gap: 16,
  },
  inputWrapper: {
    marginBottom: 4,
  },
  errorText: {
    fontSize: 12,
    color: '#FF6B6B',
    marginTop: 6,
    marginLeft: 4,
    fontWeight: '500',
  },

  // Buttons Section
  buttonContainer: {
    marginTop: 32,
    gap: 12,
  },
  ctaButton: {
    height: 56,
    borderRadius: 28,
    justifyContent: 'center',
    alignItems: 'center',
  },
  loadingButton: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
  },
  buttonText: {
    fontSize: 16,
    fontWeight: '600',
    letterSpacing: 0.3,
  },

  // Divider
  dividerContainer: {
    marginVertical: 28,
    alignItems: 'center',
  },
  divider: {
    height: 1,
    backgroundColor: 'rgba(255,255,255,0.1)',
    width: '100%',
  },
  dividerText: {
    fontSize: 13,
    color: 'rgba(255,255,255,0.5)',
    marginTop: 10,
  },

  // Social Buttons (for future use)
  socialButtonsContainer: {
    gap: 12,
    marginBottom: 24,
  },
  socialButton: {
    height: 50,
    borderRadius: 12,
    borderWidth: 1,
    borderColor: 'rgba(255,255,255,0.2)',
    justifyContent: 'center',
    alignItems: 'center',
    flexDirection: 'row',
    gap: 12,
  },
  socialButtonText: {
    fontSize: 15,
    fontWeight: '600',
    color: '#fff',
  },

  // Footer
  footerContainer: {
    marginTop: 'auto',
    marginBottom: 24,
    flexDirection: 'row',
    justifyContent: 'center',
    alignItems: 'center',
    gap: 4,
  },
  footerText: {
    opacity: 0.7,
    fontSize: 14,
    fontWeight: '500',
  },
  footerLink: {
    fontSize: 14,
    fontWeight: '700',
    color: '#1DB954',
  },

  // Gradient Overlay
  gradientOverlay: {
    position: 'absolute',
    top: 0,
    left: 0,
    right: 0,
    height: '30%',
  },
})

// Register Styles (same structure as login)
export const registerStyles = StyleSheet.create({
  // Containers
  container: {
    flex: 1,
  },
  scrollContent: {
    flexGrow: 1,
    paddingHorizontal: 20,
    paddingVertical: 16,
  },
  keyboardAvoidingView: {
    flex: 1,
  },

  // Logo Section
  logoContainer: {
    marginTop: 40,
    marginBottom: 32,
    alignItems: 'center',
  },
  spotifyLogo: {
    width: 60,
    height: 60,
    borderRadius: 12,
    backgroundColor: '#1DB954',
    justifyContent: 'center',
    alignItems: 'center',
    marginBottom: 16,
    shadowColor: '#1DB954',
    shadowOffset: { width: 0, height: 6 },
    shadowOpacity: 0.3,
    shadowRadius: 10,
    elevation: 6,
  },
  logoText: {
    fontSize: 28,
    fontWeight: '900',
    color: '#fff',
  },
  appName: {
    fontSize: 24,
    fontWeight: '900',
    letterSpacing: -0.5,
  },

  // Hero Section
  heroSection: {
    marginBottom: 32,
  },
  title: {
    fontSize: 36,
    fontWeight: '900',
    letterSpacing: -0.8,
    lineHeight: 42,
  },
  subtitle: {
    marginTop: 10,
    fontSize: 14,
    opacity: 0.7,
    lineHeight: 20,
    letterSpacing: 0.2,
  },

  // Form Section
  formContainer: {
    marginBottom: 28,
    gap: 14,
  },
  inputWrapper: {
    marginBottom: 2,
  },
  errorText: {
    fontSize: 12,
    color: '#FF6B6B',
    marginTop: 5,
    marginLeft: 4,
    fontWeight: '500',
  },

  // Buttons Section
  buttonContainer: {
    marginTop: 28,
    gap: 12,
  },
  loadingButton: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
  },
  buttonText: {
    fontSize: 16,
    fontWeight: '600',
    letterSpacing: 0.3,
  },

  // Divider
  dividerContainer: {
    marginVertical: 24,
    alignItems: 'center',
  },
  divider: {
    height: 1,
    backgroundColor: 'rgba(255,255,255,0.1)',
    width: '100%',
  },
  dividerText: {
    fontSize: 13,
    color: 'rgba(255,255,255,0.5)',
    marginTop: 10,
  },

  // Footer
  footerContainer: {
    marginTop: 'auto',
    marginBottom: 20,
    flexDirection: 'row',
    justifyContent: 'center',
    alignItems: 'center',
    gap: 4,
  },
  footerText: {
    opacity: 0.7,
    fontSize: 14,
    fontWeight: '500',
  },
  footerLink: {
    fontSize: 14,
    fontWeight: '700',
    color: '#1DB954',
  },
})

// Spotify Color Palette
export const SpotifyColors = {
  primary: '#1DB954',
  primaryDark: '#1aa34a',
  secondary: '#191414',
  background: '#121212',
  surfaceLight: '#282828',
  text: '#FFFFFF',
  textSecondary: 'rgba(255,255,255,0.7)',
  error: '#FF6B6B',
  success: '#1DB954',
  warning: '#FFB81C',
}

// Gradient Configuration
export const gradients = {
  dark: ['#0f0c29', '#1a0f3f', '#0f0c29'],
  spotify: ['#191414', '#121212', '#000000'],
  purple: ['#1a0a2e', '#16213e', '#0f3460'],
  blue: ['#0a0e27', '#1a2a4e', '#0a0e27'],
}
