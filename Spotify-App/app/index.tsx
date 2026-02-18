import { useEffect } from 'react';
import { Redirect } from 'expo-router';
import { useAuthStore } from '@/presentation/auth/store/useAuthStore';
import { View, ActivityIndicator } from 'react-native';

export default function Index() {
  const status = useAuthStore(state => state.status);
  const checkStatus = useAuthStore(state => state.checkStatus);

  useEffect(() => {
    checkStatus();
  }, []);

  if (status === 'checking') {
    return (
      <View style={{ flex: 1, justifyContent: 'center', alignItems: 'center' }}>
        <ActivityIndicator size="large" />
      </View>
    );
  }

  if (status === 'unauthenticated') {
    return <Redirect href="/(auth)/login" />;
  }

  return <Redirect href="/(drawer)/(tabs)/home" />;
}
