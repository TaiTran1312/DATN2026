// src/stores/auth.ts
import { defineStore } from 'pinia'
<<<<<<< HEAD
// @ts-ignore - api is a JS module
import api from '@/api'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null as any | null,
    isAuthenticated: false,
=======

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null as any | null,           // hoặc định nghĩa interface User
    isAuthenticated: false,
    // token: null as string | null,    // thêm nếu backend trả token
>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
  }),

  getters: {
    avatar: (state) => {
      if (!state.user) return 'https://ui-avatars.com/api/?name=User&background=random'
<<<<<<< HEAD
      return state.user.avatar || `https://ui-avatars.com/api/?name=${encodeURIComponent(state.user.full_name || 'User')}&background=random`
    },
  },

  actions: {
    login(userData: any) {
      this.user = userData
      this.isAuthenticated = true
      localStorage.setItem('user', JSON.stringify(userData))
=======
      return state.user.avatar || `https://ui-avatars.com/api/?name=${encodeURIComponent(state.user.name || 'User')}&background=random`
    },
    // fullName: (state) => state.user?.name || 'Khách',
  },

  actions: {
    login(userData: any) {  // thay any bằng interface User nếu có
      this.user = userData
      this.isAuthenticated = true
      localStorage.setItem('user', JSON.stringify(userData))
      // if (userData.token) localStorage.setItem('token', userData.token)
>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
    },

    logout() {
      this.user = null
      this.isAuthenticated = false
      localStorage.removeItem('user')
<<<<<<< HEAD
      localStorage.removeItem('token')
=======
      // localStorage.removeItem('token')
      // Nếu dùng router: router.push('/login')
>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
    },

    init() {
      try {
        const saved = localStorage.getItem('user')
<<<<<<< HEAD
        const token = localStorage.getItem('token')
        if (saved && token) {
          const parsed = JSON.parse(saved)
          this.user = parsed
          this.isAuthenticated = true
          // Đồng bộ thông tin user mới nhất từ server
          this.fetchUser()
        }
      } catch (err) {
        console.error('Failed to parse saved user from localStorage', err)
        this.logout()
      }
    },

    // Lấy thông tin user mới nhất từ server (đồng bộ khi admin sửa)
    async fetchUser() {
      try {
        const res = await api.get('/user')
        if (res.data?.user) {
          this.user = res.data.user
          localStorage.setItem('user', JSON.stringify(res.data.user))
        }
      } catch (err: any) {
        // Nếu token hết hạn hoặc user bị khóa → tự đăng xuất
        if (err.response?.status === 401 || err.response?.status === 403) {
          this.logout()
        }
        console.error('Failed to fetch user info:', err)
      }
    },
  },
})

=======
        if (saved) {
          const parsed = JSON.parse(saved)
          // Optional: kiểm tra token hết hạn hoặc gọi API verify nếu cần
          this.user = parsed
          this.isAuthenticated = true
        }
      } catch (err) {
        console.error('Failed to parse saved user from localStorage', err)
        this.logout() // xóa dữ liệu hỏng
      }
    },

    // Optional: nếu sau này cần gọi API refresh hoặc verify
    // async verifyToken() { ... }
  },
})
>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
