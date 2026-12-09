<x-minimal
    status="429"
    title="Too Many Requests"
    description="You've made too many requests. Please wait a moment and try again."
    actionText="Try Again"
    actionUrl="{{ request()->url() }}"
/>