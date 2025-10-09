/// <reference types="vite/client" />

declare module '*.vue' {
    import type { DefineComponent } from 'vue'
    const component: DefineComponent<{}, {}, any>
    export default component
}

interface ImportMetaEnv {
    readonly VITE_APP_NAME: string
    // Додай інші env змінні за потреби
}

interface ImportMeta {
    readonly env: ImportMetaEnv
}