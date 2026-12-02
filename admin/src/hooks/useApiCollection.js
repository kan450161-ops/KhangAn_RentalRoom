import { useCallback, useEffect, useState } from 'react'
import { getApiError, getCollection } from '../lib/api'

export default function useApiCollection(path) {
  const [items, setItems] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')

  const reload = useCallback(async () => {
    setLoading(true)
    try {
      const data = await getCollection(path)
      setItems(data)
      setError('')
      return true
    } catch (requestError) {
      setError(getApiError(requestError))
      return false
    } finally {
      setLoading(false)
    }
  }, [path])

  useEffect(() => {
    let active = true

    getCollection(path)
      .then((data) => {
        if (active) {
          setItems(data)
          setError('')
        }
      })
      .catch((requestError) => {
        if (active) setError(getApiError(requestError))
      })
      .finally(() => {
        if (active) setLoading(false)
      })

    return () => {
      active = false
    }
  }, [path])

  return { items, setItems, loading, error, reload }
}
