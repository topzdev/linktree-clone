export function getBackendBaseUrl() {
    if (typeof window === "undefined") {
        return (
            process.env.BACKEND_INTERNAL_URL ||
            process.env.NEXT_PUBLIC_BACKEND_URL ||
            "http://localhost:8000"
        );
    }

    return process.env.NEXT_PUBLIC_BACKEND_URL || "http://localhost:8000";
}

export function getApiBaseUrl() {
    if (typeof window === "undefined") {
        const internal = process.env.BACKEND_INTERNAL_URL;
        if (internal) {
            return `${internal.replace(/\/$/, "")}/api`;
        }
    }

    return process.env.NEXT_PUBLIC_API_URL || "http://localhost:8000/api";
}
