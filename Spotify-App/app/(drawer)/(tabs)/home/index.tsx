import { useAuthStore } from '@/presentation/auth/store/useAuthStore';
import { Text, View } from 'react-native'

export default function Home(){
  const user = useAuthStore(state => state.user);
  const userId = user?.id;

  return(
    <View>
      <Text>Home</Text>
      <Text>Usuario ID: {userId}</Text>
    </View>
  )
}