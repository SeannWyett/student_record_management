@props(['text', 'route', 'routeParams' => null])

<a
    href="{{ route($route, $routeParams ?? []) }}"
    class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-6 py-3 text-base font-semibold text-black shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200"
>
    {{ $text }}
</a>

<!--
    Reusable button component for redirecting to different pages.

    Usage examples:

    1. For subject list: use a route name that exists in your routes file.
    2. For course details: route to an existing course show route.

    Props:
    - text (required): The button label text
    - route (required): The route name to redirect to
    - routeParams (optional): Array of parameters for the route
-->