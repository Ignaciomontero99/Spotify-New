import { productsApi } from "../api/productsApi";
import { User } from "../inteface/user";

export interface AuthResponse {
    id: string;
    email: string;
    fullName: string;
    isActive: boolean;
    roles: string[];
    token: string;
}

const returnUserToken = (data: AuthResponse) => {
    const { id, email, fullName, isActive, roles, token } = data;

    const user: User = {
        id: id,
        email: email,
        fullName: fullName,
        isActive: isActive,
        roles: roles,
    };

    return { user, token };
};

export const authLogin = async (email: string, password: string) => {

    email = email.toLowerCase().trim();

    try {
        const { data } = await productsApi.post<AuthResponse>('/auth/login', { email, password });

        return returnUserToken(data);
    } catch (error) {
        console.log(error);

        return null;
    }
};

export const authCheckStatus = async () => {
    try {
        const { data } = await productsApi.get<AuthResponse>('/auth/check-status');

        return returnUserToken(data);
    } catch (error) {
        console.log(error);

        return null;
    }
};