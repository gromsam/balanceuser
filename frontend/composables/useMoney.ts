/**
 * API returns amounts as display strings with comma (e.g. "10 300,50") from backend Money::minorToDisplay.
 */
export function useMoney() {
  function format(value: string | number | null | undefined): string {
    if (value === null || value === undefined || value === '') {
      return '0,00'
    }
    if (typeof value === 'string') {
      const trimmed = value.trim()
      const compact = trimmed.replace(/\s/g, '')
      if (compact.includes(',') && /^-?\d+,\d{2}$/.test(compact)) {
        return trimmed
      }
      const normalized = compact.replace(',', '.')
      const n = Number.parseFloat(normalized)
      if (!Number.isNaN(n)) {
        return formatNumberToDisplay(n)
      }
      return trimmed
    }
    return formatNumberToDisplay(value)
  }

  return { format }
}

function formatNumberToDisplay(n: number): string {
  const minor = Math.round(n * 100)
  const negative = minor < 0
  const abs = Math.abs(minor)
  const whole = Math.floor(abs / 100)
  const frac = String(abs % 100).padStart(2, '0')
  const wholeStr = String(whole).replace(/\B(?=(\d{3})+(?!\d))/g, ' ')
  const s = `${wholeStr},${frac}`
  return negative ? `-${s}` : s
}
