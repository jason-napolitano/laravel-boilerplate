type IPVersion = 4 | 6

interface FormatIPOptions {
    version?: IPVersion | 'auto'
}

export function useIpFormatting() {
    function formatIP(value: number | bigint, options: FormatIPOptions = {}): string {
        const { version = 'auto' } = options

        const address = BigInt(value)

        if (address < 0n) {
            throw new RangeError('IP address cannot be negative.')
        }

        // Determine IP version automatically.
        const ipVersion: IPVersion = version === 'auto' ? (address <= 0xffffffffn ? 4 : 6) : version

        if (ipVersion === 4) {
            if (address > 0xffffffffn) {
                throw new RangeError('Value exceeds the IPv4 address range.')
            }

            return [
                Number((address >> 24n) & 0xffn),
                Number((address >> 16n) & 0xffn),
                Number((address >> 8n) & 0xffn),
                Number(address & 0xffn),
            ].join('.')
        }

        if (address > (1n << 128n) - 1n) {
            throw new RangeError('Value exceeds the IPv6 address range.')
        }

        const groups: string[] = []

        for (let i = 7; i >= 0; i--) {
            groups.push(((address >> BigInt(i * 16)) & 0xffffn).toString(16))
        }

        return groups.join(':')
    }

    return { formatIP }
}
