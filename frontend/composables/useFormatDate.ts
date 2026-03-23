const dateFormatter = new Intl.DateTimeFormat(undefined, {
  dateStyle: 'medium',
  timeStyle: 'short',
})

export function useFormatDate() {
  function format(iso: string | null | undefined): string {
    if (!iso) {
      return '—'
    }
    const d = new Date(iso)
    if (Number.isNaN(d.getTime())) {
      return iso
    }
    return dateFormatter.format(d)
  }

  return { format }
}
