<a href="{{ route('login') }}" 
   class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg font-semibold border-2 transition-all duration-300 hover:shadow-md text-sm"
   style="color: #6366f1; border-color: #E3DFFD; background-color: transparent;">
    {{ $slot ?? 'Login' }}
</a>

