<nav class=" sm:flex sm:space-x-6 rtl:space-x-reverse">
    <a
          class="w-full sm:w-auto hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary {{ Request::is('admin/a2zproviders') ? 'active' : '' }}"
          href="{{route('admin.a2zproviders.index')}}"
          id="icon-item-1"
          data-hs-tab="#icon-1"
          aria-controls="icon-1"
      >
        
          A2Z
      </a>
      <a
          class="w-full sm:w-auto hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary {{ Request::is('admin/smmproviders') ? 'active' : '' }}"
          href="{{route('admin.smmproviders.index')}}"
          id="icon-item-2"
          data-hs-tab="#icon-2"
          aria-controls="icon-2"
      >
          
          SMM PANEL
      </a>
      <a
          class="w-full sm:w-auto hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary {{ Request::is('admin/custom-apis') ? 'active' : '' }}"
          href="{{route('admin.custom-apis.index')}}"
          id="icon-item-3"
          data-hs-tab="#icon-3"
          aria-controls="icon-3"
      >
          مخصصة
      </a>
      <a
          class="w-full sm:w-auto hs-tab-active:font-semibold hs-tab-active:border-primary hs-tab-active:text-primary py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 dark:text-white/70 hover:text-primary {{ Request::is('admin/apis-sync-logs') ? 'active' : '' }}"
          href="{{route('admin.apis_sync_logs')}}"
          id="icon-item-3"
          data-hs-tab="#icon-3"
          aria-controls="icon-3"
      >
          سجل اخر التحديتات
      </a>
  </nav>