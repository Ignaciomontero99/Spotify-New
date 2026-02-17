import { Drawer } from 'expo-router/drawer';

export default function DrawerLayout() {
  return (
    <Drawer>
      <Drawer.Screen name="(tabs)" options={{ title: 'Inicio' }} />
      <Drawer.Screen name="profile/index" options={{ title: 'Perfil' }} />
      <Drawer.Screen name="settings/index" options={{ title: 'Configuración' }} />
      <Drawer.Screen
        name="subscription/index"
        options={{ title: 'Suscripción' }}
      />
    </Drawer>
  );
}
