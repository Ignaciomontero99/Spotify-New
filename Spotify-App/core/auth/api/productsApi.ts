import { SecureStorage } from '@/helpers/adapters/secure-storage';
import axios from 'axios';
import { Platform } from 'react-native';

const STAGE = process.env.EXPO_PUBLIC_STAGE || 'dev';

export const API_URL =
    (STAGE === 'prod')
        ? process.env.EXPO_PUBLIC_API_URL_PROD
        : (Platform.OS === 'ios')
            ? process.env.EXPO_PUBLIC_API_URL_IOS
            : process.env.EXPO_PUBLIC_API_URL_ANDROID;

const productsApi = axios.create({
    baseURL: API_URL,
});

productsApi.interceptors.request.use(async (config) => {
    const token = await SecureStorage.getItem('token');

    if (token) {
        config.headers.Authorization = 'Bearer '+token;
    }

    return config;
})

export { productsApi };