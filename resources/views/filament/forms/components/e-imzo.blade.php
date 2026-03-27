<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <div
        x-data="eImzoSelect('{{$getStatePath()}}')">
        <div class="flex justify-between items-start w-full gap-4">
            <div
                class="fi-input-wrp fi-fo-select fi-fo-select-native w-[50%] self-start">
                <div class="fi-input-wrp-content-ctn">
                    <select
                        x-model="selectedCert"
                        x-on:change="onChange"
                        class="block fi-select-input"
                    >
                        <option value="">Select eimzo</option>
                        <template x-for="item in certs" :key="item.name">
                            <option :disabled="isInvalid(item.name)"
                                    :value="JSON.stringify(item)"
                                    x-text="`${item.name} - ${item.CN} ${isInvalid(item.name) ? ' - ПРОСРОЧЕН!':''}`"
                            >
                            </option>
                        </template>
                    </select>
                </div>
            </div>
            <div
                class="w-[50%]"
            >
                <div
                    x-show="cert"
                    x-transition
                    class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900"
                >
                    <!-- HEADER -->
                    <div
                        class="flex items-start justify-between gap-4 border-b border-gray-200 px-6 py-5 dark:border-gray-700">
                        <div>
                            <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                                E-IMZO kalit
                            </h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Sertifikat ma’lumotlari
                            </p>
                        </div>

                        <span
                            class="inline-flex items-center rounded-full bg-primary-50 px-3 py-1 text-xs font-semibold text-primary-700 dark:bg-primary-900/30 dark:text-primary-300"
                            x-text="cert?.type?.toUpperCase()"
                        ></span>
                    </div>

                    <!-- BODY -->
                    <div class="space-y-6 px-6 py-6">

                        <!-- OWNER -->
                        <div>
                            <div
                                class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                F.I.Sh
                            </div>
                            <div class="mt-1 flex justify-start items-center gap-4">
                                <div class="text-base font-bold text-gray-900 dark:text-white"
                                     x-text="cert?.CN"></div>
                                <span
                                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                    :class="new Date(cert?.validTo) < new Date()
                                ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300'
                                : 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300'"
                                    x-text="new Date(cert?.validTo) < new Date() ? 'Expired' : 'Active'"
                                ></span>
                            </div>

                        </div>

                        <!-- GRID -->
                        <div class="grid gap-x-6 gap-y-5 md:grid-cols-2">

                            <div>
                                <div class="text-xs text-gray-500">PINFL</div>
                                <div class="mt-1 font-semibold text-gray-900 dark:text-white"
                                     x-show="cert"
                                     x-text="cert?.PINFL"></div>
                            </div>

                            <div>
                                <div class="text-xs text-gray-500">Serial number</div>
                                <div class="mt-1 font-semibold text-gray-900 dark:text-white"
                                     x-text="cert?.serialNumber"></div>
                            </div>

                            <div>
                                <div class="text-xs text-gray-500">TIN</div>
                                <div class="mt-1 font-semibold text-gray-900 dark:text-white"
                                     x-text="cert?.TIN"></div>
                            </div>

                            <div>
                                <div class="text-xs text-gray-500">UID</div>
                                <div class="mt-1 font-semibold text-gray-900 dark:text-white"
                                     x-text="cert?.UID"></div>
                            </div>

                            <div>
                                <div class="text-xs text-gray-500">Valid from</div>
                                <div class="mt-1 font-semibold text-gray-900 dark:text-white"
                                     x-text="formatDate(cert?.validFrom)"></div>
                            </div>

                            <div>
                                <div class="text-xs text-gray-500">Valid to</div>
                                <div class="mt-1 font-semibold text-gray-900 dark:text-white"
                                     x-text="formatDate(cert?.validTo)"></div>

                            </div>
                        </div>

                        <!-- DIVIDER -->
                        <div class="border-t border-gray-200 dark:border-gray-700"></div>

                        <!-- STORAGE -->
                        <div>
                            <div class="text-xs text-gray-500">Storage</div>
                            <div class="mt-1 font-semibold text-gray-900 dark:text-white">
                                <span x-text="cert?.disk"></span><span x-text="cert?.path"></span>
                            </div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Key name</div>
                            <div class="mt-1 break-all font-semibold text-gray-900 dark:text-white"
                                 x-text="cert?.name"></div>
                        </div>
                    </div>
                </div>
            </div>


        </div>


    </div>

</x-dynamic-component>

@pushonce('scripts')
    <script src="{{asset('js/e-imzo/e-imzo.js')}}"></script>
    <script src="{{asset('js/e-imzo/e-imzo-client.js')}}"></script>
    <script src="{{asset('js/e-imzo/EIMZO.js')}}"></script>
    <script>
        const eimzo = new EIMZO()
        document.addEventListener('alpine:init', () => {
            Alpine.data('eImzoSelect', (statePath) => ({
                state: null,
                loading: true,
                certs: [],
                selectedCert: null,
                cert: null,
                selectedCertInfo: {},
                pkcs7b64: '',
                init() {
                    this.state = this.$wire.$entangle(statePath)
                    eimzo.install().then(() => {
                        this.certs = eimzo.listAllUserKeys()
                        this.loading = false
                    })
                },
                formatDate(value) {
                    if (!value) return '-'
                    return new Date(value).toLocaleString()
                },
                async onChange(e) {
                    this.cert = null;
                    setTimeout(() => {
                        this.cert = JSON.parse(this.selectedCert)
                    }, 100)

                    let result = await eimzo.signPkcs7(this.cert, '12321312')
                    if (result.pkcs7_64?.length) {
                        let pkcs7Request = await fetch('http://localhost:9009/api/e-imzo/get-timestamp', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                payload: result.pkcs7_64,
                            })
                        })
                        if (!pkcs7Request.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);

                        }
                        let {pkcs7b64} = await pkcs7Request.json();

                        this.pkcs7b64 = pkcs7b64
                    }
                },
                isExpired(value) {
                    if (!value) return false
                    return new Date(value) < new Date()
                },
                isInvalid(value) {
                    return value === 'DS30201518739293-test'
                }
            }))
        })
    </script>
@endpushonce

