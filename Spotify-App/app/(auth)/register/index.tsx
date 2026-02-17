import { LinearGradient } from 'expo-linear-gradient'
import React, { useState } from 'react'
import {
  ActivityIndicator,
  Alert,
  KeyboardAvoidingView,
  Platform,
  ScrollView,
  View,
} from 'react-native'

import { gradients, registerStyles } from '@/constants/loginStyles'
import { ThemedText } from '@/presentation/theme/components/themed-text'
import ThemedButton from '@/presentation/theme/components/ThemedButton'
import ThemedLink from '@/presentation/theme/components/ThemedLink'
import ThemedTextInput from '@/presentation/theme/components/ThemedTextInput'
import { router } from 'expo-router'

const RegisterScreen = () => {
  const [form, setForm] = useState({
    fullName: '',
    email: '',
    password: '',
    confirmPassword: '',
  })
  const [isPosting, setIsPosting] = useState(false)
  const [errors, setErrors] = useState({
    fullName: '',
    email: '',
    password: '',
    confirmPassword: '',
  })
  const [showPassword, setShowPassword] = useState(false)
  const [showConfirmPassword, setShowConfirmPassword] = useState(false)

  // Email validation
  const validateEmail = (email: string) => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    return emailRegex.test(email)
  }

  // Form validation
  const validateForm = () => {
    const newErrors = {
      fullName: '',
      email: '',
      password: '',
      confirmPassword: '',
    }
    let isValid = true

    if (!form.fullName.trim()) {
      newErrors.fullName = 'El nombre es obligatorio'
      isValid = false
    } else if (form.fullName.trim().length < 3) {
      newErrors.fullName = 'Mínimo 3 caracteres'
      isValid = false
    }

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

    if (!form.confirmPassword) {
      newErrors.confirmPassword = 'Confirma tu contraseña'
      isValid = false
    } else if (form.password !== form.confirmPassword) {
      newErrors.confirmPassword = 'Las contraseñas no coinciden'
      isValid = false
    }

    setErrors(newErrors)
    return isValid
  }

  const onRegister = async () => {
    if (!validateForm()) {
      return
    }

    setIsPosting(true)
    try {
      // TODO: Implement actual registration API call
      // For now, just simulate the registration process
      await new Promise((resolve) => setTimeout(resolve, 1500))

      Alert.alert(
        'Éxito',
        'Cuenta creada correctamente. Por favor inicia sesión.'
      )
      
      // Reset form and navigate to login
      setForm({
        fullName: '',
        email: '',
        password: '',
        confirmPassword: '',
      })
      setErrors({ fullName: '', email: '', password: '', confirmPassword: '' })
      router.push('/(auth)/login')
    } catch (error) {
      Alert.alert('Error', 'No se pudo crear la cuenta. Intenta más tarde.')
      console.error('Register error:', error)
    } finally {
      setIsPosting(false)
    }
  }

  const handleFullNameChange = (value: string) => {
    setForm({ ...form, fullName: value })
    if (errors.fullName) setErrors({ ...errors, fullName: '' })
  }

  const handleEmailChange = (value: string) => {
    setForm({ ...form, email: value })
    if (errors.email) setErrors({ ...errors, email: '' })
  }

  const handlePasswordChange = (value: string) => {
    setForm({ ...form, password: value })
    if (errors.password) setErrors({ ...errors, password: '' })
  }

  const handleConfirmPasswordChange = (value: string) => {
    setForm({ ...form, confirmPassword: value })
    if (errors.confirmPassword) setErrors({ ...errors, confirmPassword: '' })
  }

  return (
    <LinearGradient
      colors={gradients.spotify}
      start={{ x: 0, y: 0 }}
      end={{ x: 1, y: 1 }}
      style={registerStyles.container}
    >
      <KeyboardAvoidingView
        behavior={Platform.OS === 'ios' ? 'padding' : undefined}
        style={registerStyles.keyboardAvoidingView}
      >
        <ScrollView
          contentContainerStyle={registerStyles.scrollContent}
          keyboardShouldPersistTaps="handled"
          scrollEnabled={true}
          nestedScrollEnabled={true}
          showsVerticalScrollIndicator={false}
        >
          {/* LOGO SECTION */}
          <View style={registerStyles.logoContainer}>
            <View style={registerStyles.spotifyLogo}>
              <ThemedText style={registerStyles.logoText}>♪</ThemedText>
            </View>
            <ThemedText style={registerStyles.appName}>
              SoundStream
            </ThemedText>
          </View>

          {/* HERO SECTION */}
          <View style={registerStyles.heroSection}>
            <ThemedText style={registerStyles.title}>
              Crear cuenta
            </ThemedText>

            <ThemedText style={registerStyles.subtitle}>
              Únete a millones de oyentes
            </ThemedText>
          </View>

          {/* FORM SECTION */}
          <View style={registerStyles.formContainer}>
            {/* Full Name Input */}
            <View style={registerStyles.inputWrapper}>
              <ThemedTextInput
                placeholder="Nombre completo"
                autoCapitalize="words"
                autoComplete="name"
                icon="person-outline"
                value={form.fullName}
                onChangeText={handleFullNameChange}
                editable={!isPosting}
                color={errors.email ? '#ff4d4d' : '#fff'}
              />
              {errors.fullName && (
                <ThemedText style={registerStyles.errorText}>
                  {errors.fullName}
                </ThemedText>
              )}
            </View>

            {/* Email Input */}
            <View style={registerStyles.inputWrapper}>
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
                <ThemedText style={registerStyles.errorText}>
                  {errors.email}
                </ThemedText>
              )}
            </View>

            {/* Password Input */}
            <View style={registerStyles.inputWrapper}>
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
                <ThemedText style={registerStyles.errorText}>
                  {errors.password}
                </ThemedText>
              )}
            </View>

            {/* Confirm Password Input */}
            <View style={registerStyles.inputWrapper}>
              <ThemedTextInput
                placeholder="Confirmar contraseña"
                secureTextEntry={!showConfirmPassword}
                autoCapitalize="none"
                icon={
                  showConfirmPassword ? 'eye-off-outline' : 'eye-outline'
                }
                value={form.confirmPassword}
                onChangeText={handleConfirmPasswordChange}
                editable={!isPosting}
                onIconPress={() => setShowConfirmPassword(!showConfirmPassword)}
                color={errors.email ? '#ff4d4d' : '#fff'}
              />
              {errors.confirmPassword && (
                <ThemedText style={registerStyles.errorText}>
                  {errors.confirmPassword}
                </ThemedText>
              )}
            </View>

            {/* Register Button */}
            <View style={registerStyles.buttonContainer}>
              <ThemedButton
                onPress={onRegister}
                disabled={
                  isPosting ||
                  !form.fullName ||
                  !form.email ||
                  !form.password ||
                  !form.confirmPassword
                }
              >
                {isPosting ? (
                  <View style={registerStyles.loadingButton}>
                    <ActivityIndicator color="#fff" size="small" />
                    <ThemedText style={registerStyles.buttonText}>
                      Creando cuenta...
                    </ThemedText>
                  </View>
                ) : (
                  <ThemedText style={registerStyles.buttonText}>
                    Crear cuenta
                  </ThemedText>
                )}
              </ThemedButton>
            </View>
          </View>

          {/* DIVIDER */}
          <View style={registerStyles.dividerContainer}>
            <View style={registerStyles.divider} />
            <ThemedText style={registerStyles.dividerText}>
              ¿Ya tienes cuenta?
            </ThemedText>
          </View>

          {/* FOOTER */}
          <View style={registerStyles.footerContainer}>
            <ThemedLink href="/(auth)/login">
              Inicia sesión
            </ThemedLink>
          </View>
        </ScrollView>
      </KeyboardAvoidingView>
    </LinearGradient>
  )
}

export default RegisterScreen