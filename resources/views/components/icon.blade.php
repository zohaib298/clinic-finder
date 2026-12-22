@props(['name'])
{!! preg_replace(['/\s+/', '/class="[^"]*"/', '/stroke-width="2"/'], [' ', 'class="'.e($attributes->get('class', 'h-5 w-5')).'" aria-hidden="true"', 'stroke-width="1.75"'], file_get_contents(resource_path("icons/{$name}.svg"))) !!}
