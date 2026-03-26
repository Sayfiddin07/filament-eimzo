<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <div
        x-data="eImzoSelect('{{$getStatePath()}}')">
        <div
            x-show="!loading"
            class="fi-input-wrp fi-fo-select fi-fo-select-native">
            <div class="fi-input-wrp-content-ctn">
                <select
                    x-model="selectedCert"
                    x-on:change="onChange"

                    class="fi-select-input"
                >
                    <option value="">Select eimzo</option>
                    <template x-for="item in certs" :key="item.name">
                        <option :value="JSON.stringify(item)" x-text="`${item.name} - ${item.CN}`"></option>
                    </template>
                </select>
            </div>
        </div>
        <div
            x-show="cert"
            style="
                border: 1px solid #dcdfe4;
                border-radius: 16px;
                background: #ffffff;
                overflow: hidden;
                box-shadow: 0 1px 3px rgba(16, 24, 40, 0.08);
                font-family: inherit;
        "
        >
            <div
                style="
            padding: 20px 24px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        "
            >
                <div>
                    <div style="font-size: 18px; font-weight: 700; color: #111827;">
                        E-IMZO kalit ma’lumotlari
                    </div>
                    <div style="margin-top: 4px; font-size: 13px; color: #6b7280;">
                        Sertifikat va foydalanuvchi ma’lumotlari
                    </div>
                </div>

                <div
                    x-text="cert.type?.toUpperCase()"
                    style="
                padding: 6px 10px;
                border-radius: 999px;
                background: #eef2ff;
                color: #3730a3;
                font-size: 12px;
                font-weight: 700;
                line-height: 1;
                white-space: nowrap;
            "
                ></div>
            </div>

            <div style="padding: 24px; display: grid; gap: 20px;">
                <div>
                    <div style="font-size: 12px; color: #6b7280; margin-bottom: 6px;">
                        F.I.Sh
                    </div>
                    <div
                        x-text="cert.CN"
                        style="font-size: 16px; font-weight: 700; color: #111827;"
                    ></div>
                </div>

                <div
                    style="
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 16px 24px;
            "
                >
                    <div>
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 6px;">PINFL</div>
                        <div x-text="cert.PINFL" style="font-size: 14px; font-weight: 700; color: #111827;"></div>
                    </div>

                    <div>
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 6px;">Serial Number</div>
                        <div x-text="cert.serialNumber" style="font-size: 14px; font-weight: 700; color: #111827;"></div>
                    </div>

                    <div>
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 6px;">TIN</div>
                        <div x-text="cert.TIN" style="font-size: 14px; font-weight: 700; color: #111827;"></div>
                    </div>

                    <div>
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 6px;">UID</div>
                        <div x-text="cert.UID" style="font-size: 14px; font-weight: 700; color: #111827;"></div>
                    </div>

                    <div>
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 6px;">Valid From</div>
                        <div x-text="(cert.validFrom)" style="font-size: 14px; font-weight: 700; color: #111827;"></div>
                    </div>

                    <div>
                        <div
                            style="
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        gap: 12px;
                        margin-bottom: 6px;
                    "
                        >
                            <div style="font-size: 12px; color: #6b7280;">Valid To</div>

                            <span
                                x-text="(cert.validTo) ? 'Expired' : 'Active'"
                                :style="(cert.validTo)
                            ? 'padding:4px 8px;border-radius:999px;background:#fef2f2;color:#b91c1c;font-size:11px;font-weight:700;'
                            : 'padding:4px 8px;border-radius:999px;background:#ecfdf3;color:#027a48;font-size:11px;font-weight:700;'"
                            ></span>
                        </div>

                        <div x-text="formatDate(cert.validTo)" style="font-size: 14px; font-weight: 700; color: #111827;"></div>
                    </div>
                </div>

                <div style="border-top: 1px solid #e5e7eb;"></div>

                <div>
                    <div style="font-size: 12px; color: #6b7280; margin-bottom: 6px;">Storage</div>
                    <div style="font-size: 14px; font-weight: 700; color: #111827;">
                        <span x-text="cert.disk"></span><span x-text="cert.path"></span>
                    </div>
                </div>

                <div>
                    <div style="font-size: 12px; color: #6b7280; margin-bottom: 6px;">Key Name</div>
                    <div
                        x-text="cert.name"
                        style="font-size: 14px; font-weight: 700; color: #111827; word-break: break-all;"
                    ></div>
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
                init() {
                    this.state = this.$wire.$entangle(statePath)
                    eimzo.install().then(() => {
                        this.certs = eimzo.listAllUserKeys()
                        this.loading = false
                    })
                },

                async onChange(e) {
                    this.cert = JSON.parse(this.selectedCert)
                    // let result = await eimzo.signPkcs7(this.cert, '12321312')
                    // if(result.pkcs7_64?.length){
                    //     await fetch('http://localhost:9009/api/e-imzo/get-timestamp',{
                    //         method: 'POST',
                    //         headers: {
                    //             'Content-Type': 'application/json',
                    //             'Accept': 'application/json',
                    //         },
                    //         body: JSON.stringify({
                    //             payload: result.pkcs7_64,
                    //         })
                    //     })
                    // }
                },

            }))
        })
    </script>
@endpushonce

