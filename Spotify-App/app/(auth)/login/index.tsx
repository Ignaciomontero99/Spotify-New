import { LinearGradient } from 'expo-linear-gradient'
import React, { useState } from 'react'
import {
  ActivityIndicator,
  Alert,
  KeyboardAvoidingView,
  Platform,
  ScrollView,
  View
} from 'react-native'

import { gradients, loginStyles } from '@/constants/loginStyles'
import { useAuthStore } from '@/presentation/auth/store/useAuthStore'
import { ThemedText } from '@/presentation/theme/components/themed-text'
import ThemedButton from '@/presentation/theme/components/ThemedButton'
import ThemedLink from '@/presentation/theme/components/ThemedLink'
import ThemedTextInput from '@/presentation/theme/components/ThemedTextInput'
import { router } from 'expo-router'

const LoginScreen = () => {
  const { login } = useAuthStore()

  const [form, setForm] = useState({ email: '', password: '' })
  const [isPosting, setIsPosting] = useState(false)
  const [errors, setErrors] = useState({ email: '', password: '' })
  const [showPassword, setShowPassword] = useState(false)

  // Email validation
  const validateEmail = (email: string) => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    return emailRegex.test(email)
  }

  // Form validation
  const validateForm = () => {
    const newErrors = { email: '', password: '' }
    let isValid = true

    if (!form.email.trim()) {
      newErrors.email = 'El email es obligatorio'
      isValid = false
    } else if (!validateEmail(form.email)) {
      newErrors.email = 'Email inválido'
      isValid = false
    }

    if (!form.password) {
      newErrors.password = 'La contraseña es obligatoria'
      isValid = false
    } else if (form.password.length < 6) {
      newErrors.password = 'Mínimo 6 caracteres'
      isValid = false
    }

    setErrors(newErrors)
    return isValid
  }

  const onLogin = async () => {
    if (!validateForm()) {
      return
    }

    setIsPosting(true)
    try {
      const successful = await login(form.email.trim(), form.password)

      if (successful) {
        // Reset form
        setForm({ email: '', password: '' })
        setErrors({ email: '', password: '' })
        router.replace('/(drawer)/(tabs)/home');
        return
      }

      Alert.alert(
        'Error de acceso',
        'Usuario o contraseña incorrectos. Verifica tus credenciales e intenta de nuevo.'
      )
      setForm({ ...form, password: '' })
    } catch (error) {
      Alert.alert('Error', 'Ocurrió un error. Intenta más tarde.')
      console.error('Login error:', error)
    } finally {
      setIsPosting(false)
    }
  }

  const handleEmailChange = (value: string) => {
    setForm({ ...form, email: value })
    if (errors.email) setErrors({ ...errors, email: '' })
  }

  const handlePasswordChange = (value: string) => {
    setForm({ ...form, password: value })
    if (errors.password) setErrors({ ...errors, password: '' })
  }

  return (
    <LinearGradient
      colors={gradients.spotify}
      start={{ x: 0, y: 0 }}
      end={{ x: 1, y: 1 }}
      style={loginStyles.container}
    >
      <KeyboardAvoidingView
        behavior={Platform.OS === 'ios' ? 'padding' : undefined}
        style={loginStyles.keyboardAvoidingView}
      >
        <ScrollView
          contentContainerStyle={loginStyles.scrollContent}
          keyboardShouldPersistTaps="handled"
          scrollEnabled={true}
          nestedScrollEnabled={true}
          showsVerticalScrollIndicator={false}
        >
          {/* LOGO SECTION */}
          <View style={loginStyles.logoContainer}>
            <View style={loginStyles.spotifyLogo}>
              <ThemedText style={loginStyles.logoText}>♪</ThemedText>
            </View>
            <ThemedText style={loginStyles.appName}>
              SoundStream
            </ThemedText>
          </View>

          {/* HERO SECTION */}
          <View style={loginStyles.heroSection}>
            <ThemedText style={loginStyles.title}>
              Inicia sesión
            </ThemedText>

            <ThemedText style={loginStyles.subtitle}>
              Disfruta de tu música favorita sin límites
            </ThemedText>
          </View>

          {/* FORM SECTION */}
          <View style={loginStyles.formContainer}>
            {/* Email Input */}
            <View style={loginStyles.inputWrapper}>
              <ThemedTextInput
                placeholder="Correo electrónico"
                keyboardType="email-address"
                autoCapitalize="none"
                autoComplete="email"
                icon="mail-outline"
                value={form.email}
                onChangeText={handleEmailChange}
                editable={!isPosting}
                color={errors.email ? '#ff4d4d' : '#fff'}
              />
              {errors.email && (
                <ThemedText style={loginStyles.errorText}>
                  {errors.email}
                </ThemedText>
              )}
            </View>

            {/* Password Input */}
            <View style={loginStyles.inputWrapper}>
              <ThemedTextInput
                placeholder="Contraseña"
                secureTextEntry={!showPassword}
                autoCapitalize="none"
                autoComplete="password"
                icon={showPassword ? 'eye-off-outline' : 'eye-outline'}
                value={form.password}
                onChangeText={handlePasswordChange}
                editable={!isPosting}
                onIconPress={() => setShowPassword(!showPassword)}
                color={errors.email ? '#ff4d4d' : '#fff'}
              />
              {errors.password && (
                <ThemedText style={loginStyles.errorText}>
                  {errors.password}
                </ThemedText>
              )}
            </View>

            {/* Login Button */}
            <View style={loginStyles.buttonContainer}>
              <ThemedButton
                onPress={onLogin}
                disabled={isPosting || !form.email || !form.password}
              >
                {isPosting ? (
                  <View style={loginStyles.loadingButton}>
                    <ActivityIndicator color="#fff" size="small" />
                    <ThemedText style={loginStyles.buttonText}>
                      Conectando...
                    </ThemedText>
                  </View>
                ) : (
                  <ThemedText style={loginStyles.buttonText}>
                    Continuar
                  </ThemedText>
                )}
              </ThemedButton>
            </View>
          </View>

          {/* DIVIDER */}
          <View style={loginStyles.footerContainer}>
            <ThemedLink href="/(drawer)/home">
              Continuar
            </ThemedLink>
          </View>

          {/* FOOTER */}
          <View style={loginStyles.footerContainer}>
            <ThemedLink href="/(auth)/register">
              ¿Nuevo en SoundStream?
            </ThemedLink>
          </View>
        </ScrollView>
      </KeyboardAvoidingView>
    </LinearGradient>
  )
}

export default LoginScreen
