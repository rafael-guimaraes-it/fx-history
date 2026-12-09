import { keepPreviousData, useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { fetchConversions, saveConversion } from '../services/conversionsService'
import type { ConversionFilters } from '../types/conversions'
import { queryKeys } from './queryKeys'

export function useConversions(filters: ConversionFilters) {
  return useQuery({
    queryKey: queryKeys.conversions.list(filters),
    queryFn: () => fetchConversions(filters),
    placeholderData: keepPreviousData,
  })
}

export function useSaveConversion() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: saveConversion,
    onSuccess: () => queryClient.invalidateQueries({ queryKey: queryKeys.conversions.all }),
  })
}
