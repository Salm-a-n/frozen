// app/rewards/lib/reward-apis-client.ts

import { RewardResponse, UserRewardsResponse, LoginResponse, RegisterResponse } from "../types/reward";

// ✅ DIRECT HARDCODED URL - no variables, no template literals
const API_URL =  'http://localhost:8000/api';

async function apiFetch<T>(url: string, options?: RequestInit): Promise<{ data: T | null; error: string | null }> {
    try {
        console.log('📡 Fetching:', url);
        
        const res = await fetch(url, options);
        
        const contentType = res.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            const text = await res.text();
            console.error('Non-JSON response:', text.substring(0, 200));
            return { data: null, error: 'Server returned non-JSON response' };
        }
        
        const data = await res.json();
        
        if (!res.ok) {
            return { data: null, error: data.message || data.error || "An error occurred" };
        }
        
        return { data, error: null };
    } catch (err) {
        console.error('API Fetch Error:', err);
        return { data: null, error: err instanceof Error ? err.message : "An unexpected error occurred" };
    }
}

const postJSON = <T = any>(url: string, body: object) =>
    apiFetch<T>(url, {
        method: "POST",
        headers: { 
            "Content-Type": "application/json",
            "Accept": "application/json"
        },
        body: JSON.stringify(body),
    });

// ✅ USING DIRECT STRING CONCATENATION - NOT template literals
export const verifyCode = async (code: string) => {
    const url = API_URL + '/verify-code';
    console.log('📤 verifyCode URL:', url);
    return postJSON<RewardResponse>(url, { code });
};

export const loginMember = async (payload: any, uuid: string) => {
    const url = API_URL + '/login-member';
    console.log('📤 loginMember URL:', url);
    return postJSON<LoginResponse>(
        url,
        {
            email_or_phone: payload.email,
            password: payload.password,
            uuid: uuid ? uuid : ""
        }
    );
}

export const registerMember = async (payload: any) => {
    const url = API_URL + '/register-member';
    console.log('📤 registerMember URL:', url);
    return postJSON<RegisterResponse>(
        url,
        {
            full_name: payload.name,
            email_or_phone: payload.email,
            password: payload.password,
            password_confirmation: payload.confirmPassword,
        }
    );
}

// export const getRandomReward = async (loginId: string) => {
//     const url = API_URL + '/random-reward';
//     console.log('📤 getRandomReward URL:', url);
//     return postJSON<RewardResponse>(url, { login_id: loginId });
//};

export const getUserReward = async (loginId: string) => {
    const url = API_URL + '/get-reward-by-user';
    console.log('📤 getUserReward URL:', url);
    return postJSON<UserRewardsResponse>(url, { login_id: loginId });
};

export const getUserGameReward = async (loginId: string) => {
    const url = API_URL + '/get-user-game-reward';
    console.log('📤 getUserGameReward URL:', url);
    return postJSON<UserRewardsResponse>(url, { login_id: loginId });
};

export const claimReward = async (loginId: string) => {
    const url = API_URL + '/button-claim-reward';
    console.log('📤 claimReward URL:', url);
    return postJSON<RewardResponse>(url, { login_id: loginId });
};

export const fetchUserRewards = async (loginId: string) => {
    const url = API_URL + '/reward/all';
    console.log('📤 fetchUserRewards URL:', url);
    return postJSON(url, { login_id: loginId }) as Promise<{ data: UserRewardsResponse; error: any }>;
};
// Create a GET request function
async function getFetch<T>(url: string): Promise<{ data: T | null; error: string | null }> {
    try {
        console.log('📡 Fetching GET:', url);
        
        const res = await fetch(url, {
            method: "GET",
            headers: { 
                "Accept": "application/json"
            },
        });
        
        const contentType = res.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            const text = await res.text();
            console.error('Non-JSON response:', text.substring(0, 200));
            return { data: null, error: 'Server returned non-JSON response' };
        }
        
        const data = await res.json();
        
        if (!res.ok) {
            return { data: null, error: data.message || data.error || "An error occurred" };
        }
        
        return { data, error: null };
    } catch (err) {
        console.error('API Fetch Error:', err);
        return { data: null, error: err instanceof Error ? err.message : "An unexpected error occurred" };
    }
}

// Change getRandomReward to use GET instead of POST
export const getRandomReward = async (loginId: string) => {
    const url = API_URL + '/random-reward?login_id=' + loginId;  // Query params for GET
    console.log('📤 getRandomReward URL:', url);
    return getFetch<RewardResponse>(url);  // Use GET instead of postJSON
};

//for logout
export const logoutMember = async () => {
    try {
        const response = await fetch(`${API_URL}/logout`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
        });
        
        const data = await response.json();
        return { data, error: null };
    } catch (error) {
        console.error('Logout error:', error);
        return { data: null, error: 'Failed to logout' };
    }
};