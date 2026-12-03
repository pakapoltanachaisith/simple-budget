<div class="input w-full pr-0 overflow-hidden" x-data="{ hide: false }">
  <input
    :type="hide ? 'password' : 'text'"
    class="w-full"
    {{ $attributes->merge() }}
  >
  <button
    type="button"
    class="btn btn-square btn-ghost rounded-l-none"
    @click="hide = !hide"
  >
    <template x-if="hide">
      <x-icons.eye-open class="size-4" />
    </template>
    <template x-if="!hide">
      <x-icons.eye-closed class="size-4" />
    </template>
  </button>
</div>
