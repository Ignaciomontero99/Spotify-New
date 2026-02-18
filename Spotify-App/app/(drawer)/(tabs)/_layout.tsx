import { Ionicons } from '@expo/vector-icons'
import { Tabs } from 'expo-router'

export default function TabsLayout() {
  return (
    <Tabs>
      <Tabs.Screen 
        name="home/index" 
        options={{ 
          title: 'Home',
          headerShown: false,
          tabBarIcon: ({ focused }) => (
            <Ionicons name={focused ? 'home' : 'home-outline'} size={24} color={focused ? '#1DB954' : '#888'} />
          )
        }} />
      <Tabs.Screen 
        name="search/index" 
        options={{ 
          title: 'Buscar',
          headerShown: false,
          tabBarIcon: ({ focused }) => (
            <Ionicons name={focused ? 'search' : 'search-outline'} size={24} color={focused ? '#1DB954' : '#888'} />
          )
        }} />
      <Tabs.Screen 
        name="library/index" 
        options={{ 
          title: 'Biblioteca',
          headerShown: false,
          tabBarIcon: ({ focused }) => (
            <Ionicons name={focused ? 'library' : 'library-outline'} size={24} color={focused ? '#1DB954' : '#888'} />
          )
        }} />
      <Tabs.Screen 
        name="add/index" 
        options={{ 
          title: 'Añadir',
          headerShown: false,
          tabBarIcon: ({ focused }) => (
            <Ionicons name={focused ? 'add-circle' : 'add-circle-outline'} size={24} color={focused ? '#1DB954' : '#888'} />
          )
        }} />
    </Tabs>
  )
}
