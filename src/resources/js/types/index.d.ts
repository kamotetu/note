export interface User {
    id: number;
    name: string;
    email: string;
    email_verified_at?: string;
}

export type PageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    auth: {
        user: User;
    };
};

export interface FlashProps {
    good?: string | null;
    bad?: string | null;
    id?: string | null;
}

export type AppPageProps = PageProps<{
    flash: FlashProps
}>

export interface PaperProps {
    id: number;
    local_id?: number | null;
    label_id?: number | null;
    title?: string | null;
    html?: string | null;
    user_id?: number | null;
    rank: number;
    version: number;
    created_at: string | null;
    updated_at: string | null;
}
