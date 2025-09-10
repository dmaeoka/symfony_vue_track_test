import { defineStore } from 'pinia';
import axios from 'axios';

interface Track {
    id?: number;
    title: string;
    artist: string;
    duration: number;
    isrc?: string;
}

interface Pagination {
    current_page: number;
    total_items: number;
    items_per_page: number;
    total_pages: number;
}

export const useTrackStore = defineStore('trackStore', {
    state: () => ({
        tracks: [] as Track[],
        isLoading: false,
        pagination: null as Pagination | null,
    }),
    getters: {
        rangeStart(state) {
            if (!state.pagination) return 0;
            return (state.pagination.current_page - 1) * state.pagination.items_per_page + 1;
        },
        rangeEnd(state) {
            if (!state.pagination) return 0;
            const end = state.pagination.current_page * state.pagination.items_per_page;
            return end > state.pagination.total_items ? state.pagination.total_items : end;
        },
    },
    actions: {
        async fetchTracks(page: number = 1) {
            this.isLoading = true;
            try {
                const response = await axios.get(`${import.meta.env.VITE_API_BASE_URL}/tracks?page=${page}`);
                this.tracks = response.data.data?.items ?? [];
                this.pagination = response.data.data?.pagination ?? null;
            } catch (error) {
                console.error('Failed to fetch tracks:', error);
            } finally {
                this.isLoading = false;
            }
        },
        async deleteTrack(id: number) {
            try {
                await axios.delete(`${import.meta.env.VITE_API_BASE_URL}/tracks/${id}`);
                this.tracks = this.tracks.filter(t => t.id !== id);
                if (this.pagination) {
                    this.pagination.total_items--;
                }
            } catch (error) {
                console.error('Failed to delete track:', error);
            }
        },
        async addTrack(track: Track) {
            const response = await axios.post(`${import.meta.env.VITE_API_BASE_URL}/tracks`, track);
            const newTrack = response.data.data;
            this.tracks.unshift(newTrack);
            if (this.pagination) {
                this.pagination.total_items++;
            }
        },
        async updateTrack(id: number, track: Track) {
            const response = await axios.put(`${import.meta.env.VITE_API_BASE_URL}/tracks/${id}`, track);
            const updatedTrack = response.data.data;
            const index = this.tracks.findIndex(t => t.id === id);
            if (index !== -1) {
                this.tracks[index] = updatedTrack;
            }
        },
    },
});
