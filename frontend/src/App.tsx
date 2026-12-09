import { QueryClientProvider } from '@tanstack/react-query'
import { useState } from 'react'
import { Toaster } from 'sonner'
import { createQueryClient } from './lib/queryClient'
import { HomePage } from './pages/HomePage'

export default function App() {
  const [queryClient] = useState(createQueryClient)

  return (
    <QueryClientProvider client={queryClient}>
      <HomePage />
      <Toaster richColors position="top-right" />
    </QueryClientProvider>
  )
}
