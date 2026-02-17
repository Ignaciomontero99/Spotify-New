import { authCheckStatus, authLogin } from "@/core/auth/actions/auth-actions";
import { User } from "@/core/auth/inteface/user";
import { SecureStorage } from "@/helpers/adapters/secure-storage";
import { create } from 'zustand'

export type AuthStatus = 'authenticated' | 'unauthenticated' | 'checking';

export interface AuthState {
    status: AuthStatus;
    token?: string;
    user?: User;

    changeStatus: (token?: string, user?: User) => Promise<boolean>;
    login: (email: string, password: string) => Promise<boolean>;
    checkStatus: () => Promise<void>;
    logout: () => Promise<void>;
}

export const useAuthStore = create<AuthState>()((set, get) => ({

    //Properties
    status: 'checking',
    token: undefined,
    user: undefined,

    //Actions
    changeStatus: async (token?: string, user?: User) => {
        if (!token || !user) {
            set({ status: 'unauthenticated', token: undefined, user: undefined });

            await SecureStorage.deleteItem('token');

            return false;
        }

        set({ status: 'authenticated', token: token, user: user });

        await SecureStorage.setItem('token', token)

        return true;
    },

    login: async (email: string, password: string) => {
        const resp = await authLogin(email, password);

        return get().changeStatus(resp?.token, resp?.user);
    },

    checkStatus: async () => {
        if (get().user) {
            return;
        }

        const resp = await authCheckStatus();

        get().changeStatus(resp?.token, resp?.user);
    },


    logout: async () => {
        await SecureStorage.deleteItem('token');

        set({ status: "unauthenticated", token: undefined, user: undefined });
    }
}));