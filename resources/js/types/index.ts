export interface User {
    id: number;
    name: string;
    email: string;
    role: 'admin' | 'teacher' | 'parent' | 'student';
    phone?: string;
    birth_date?: string;
    grade_level?: number;
    parent_id?: number;
    bio?: string;
    is_active: boolean;
    email_verified_at?: string;
    created_at: string;
    updated_at: string;
}

export interface Teacher extends User {
    role: 'teacher';
    bio: string;
}

export interface Parent extends User {
    role: 'parent';
    children?: Student[];
}

export interface Student extends User {
    role: 'student';
    parent_id: number;
    grade_level: number;
    parent?: Parent;
}

export interface Lesson {
    id: number;
    title: string;
    description: string;
    teacher_id: number;
    teacher: Teacher;
    subject: 'math' | 'algebra' | 'geometry' | 'calculus';
    grade_level: number;
    duration: number;
    max_students: number;
    price: number;
    status: 'scheduled' | 'ongoing' | 'completed' | 'cancelled';
    scheduled_at: string;
    started_at?: string;
    ended_at?: string;
    meeting_link?: string;
    notes?: string;
    is_available: boolean;
    bookings_count: number;
    bookings?: Booking[];
    created_at: string;
    updated_at: string;
    deleted_at?: string;
}

export interface Booking {
    id: number;
    lesson_id: number;
    lesson: Lesson;
    student_id: number;
    student: User;
    booked_by: number;
    bookedBy?: User;
    status: 'pending' | 'confirmed' | 'cancelled' | 'completed';
    cancellation_reason?: string;
    cancelled_at?: string;
    attendance_score?: number;
    feedback?: string;
    created_at: string;
    updated_at: string;
}

export interface Subscription {
    id: number;
    user_id: number;
    user: User;
    student_id: number;
    student: User;
    plan: 'trial' | 'basic' | 'premium';
    status: 'active' | 'cancelled' | 'expired' | 'suspended';
    lessons_per_month: number;
    lessons_used: number;
    price: number;
    payment_method?: string;
    starts_at: string;
    ends_at: string;
    cancelled_at?: string;
    created_at: string;
    updated_at: string;
}

export interface PaginatedResponse<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
    links: Array<{
        url: string | null;
        label: string;
        active: boolean;
    }>;
}

export interface PageProps {
    auth: {
        user: User;
    };
    flash?: {
        success?: string;
        error?: string;
        info?: string;
        warning?: string;
    };
    errors?: Record<string, string>;
}

// Inertia page props type helper
export type InertiaSharedProps<T = Record<string, unknown>> = T & PageProps;