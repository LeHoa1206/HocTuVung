// HocTuVung JavaScript Application

class HocTuVungApp {
    constructor() {
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.setupFlashcards();
        this.setupQuiz();
        this.setupDictionary();
        this.setupNotifications();
        this.setupDarkMode();
    }

    setupEventListeners() {
        // CSRF token for AJAX requests
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        // Form submissions
        document.addEventListener('submit', (e) => {
            if (e.target.classList.contains('ajax-form')) {
                e.preventDefault();
                this.handleAjaxForm(e.target);
            }
        });

        // Auto-hide flash messages
        setTimeout(() => {
            const alerts = document.querySelectorAll('[role="alert"]');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease-out';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    }

    setupFlashcards() {
        const flashcards = document.querySelectorAll('.flashcard');
        
        flashcards.forEach(flashcard => {
            const front = flashcard.querySelector('.flashcard-front');
            const back = flashcard.querySelector('.flashcard-back');
            
            if (front && back) {
                flashcard.addEventListener('click', () => {
                    flashcard.classList.toggle('flipped');
                });
            }
        });
    }

    setupQuiz() {
        const quizOptions = document.querySelectorAll('.quiz-option');
        
        quizOptions.forEach(option => {
            option.addEventListener('click', () => {
                const question = option.closest('.quiz-question');
                const allOptions = question.querySelectorAll('.quiz-option');
                
                // Remove previous selections
                allOptions.forEach(opt => opt.classList.remove('selected'));
                
                // Select current option
                option.classList.add('selected');
                
                // Enable submit button if exists
                const submitBtn = question.querySelector('.quiz-submit');
                if (submitBtn) {
                    submitBtn.disabled = false;
                }
            });
        });
    }

    setupDictionary() {
        const searchInput = document.getElementById('dictionary-search');
        if (!searchInput) return;

        let searchTimeout;
        
        searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            const query = e.target.value.trim();
            
            if (query.length < 2) {
                this.hideSuggestions();
                return;
            }
            
            searchTimeout = setTimeout(() => {
                this.searchWords(query);
            }, 300);
        });

        // Hide suggestions when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.search-container')) {
                this.hideSuggestions();
            }
        });
    }

    async searchWords(query) {
        try {
            const response = await fetch(`/api/words/search?q=${encodeURIComponent(query)}`);
            const words = await response.json();
            
            this.showSuggestions(words);
        } catch (error) {
            console.error('Search error:', error);
        }
    }

    showSuggestions(words) {
        const container = document.querySelector('.search-container');
        let suggestionsEl = container.querySelector('.search-suggestions');
        
        if (!suggestionsEl) {
            suggestionsEl = document.createElement('div');
            suggestionsEl.className = 'search-suggestions';
            container.appendChild(suggestionsEl);
        }
        
        suggestionsEl.innerHTML = words.map(word => `
            <div class="search-suggestion" data-word-id="${word.id}">
                <div class="font-medium">${word.lemma}</div>
                <div class="text-sm text-gray-600">${word.meaning_vn || word.meaning_en}</div>
            </div>
        `).join('');
        
        // Add click handlers
        suggestionsEl.querySelectorAll('.search-suggestion').forEach(item => {
            item.addEventListener('click', () => {
                const wordId = item.dataset.wordId;
                window.location.href = `/words/${wordId}`;
            });
        });
    }

    hideSuggestions() {
        const suggestionsEl = document.querySelector('.search-suggestions');
        if (suggestionsEl) {
            suggestionsEl.remove();
        }
    }

    setupNotifications() {
        // Toast notification system
        this.showToast = (message, type = 'info', duration = 3000) => {
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.textContent = message;
            
            document.body.appendChild(toast);
            
            // Show toast
            setTimeout(() => toast.classList.add('show'), 100);
            
            // Hide toast
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, duration);
        };
    }

    setupDarkMode() {
        const darkModeToggle = document.getElementById('dark-mode-toggle');
        if (!darkModeToggle) return;

        // Check for saved theme preference or default to 'light'
        const currentTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', currentTheme);

        darkModeToggle.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
        });
    }

    async handleAjaxForm(form) {
        const formData = new FormData(form);
        const url = form.action;
        const method = form.method || 'POST';
        
        try {
            const response = await fetch(url, {
                method: method,
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-Token': this.csrfToken
                }
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showToast(result.message || 'Thành công!', 'success');
                
                if (result.redirect) {
                    setTimeout(() => {
                        window.location.href = result.redirect;
                    }, 1000);
                }
            } else {
                this.showToast(result.message || 'Có lỗi xảy ra!', 'error');
            }
        } catch (error) {
            console.error('Form submission error:', error);
            this.showToast('Có lỗi xảy ra!', 'error');
        }
    }

    // Utility methods
    formatTime(seconds) {
        const minutes = Math.floor(seconds / 60);
        const remainingSeconds = seconds % 60;
        return `${minutes}:${remainingSeconds.toString().padStart(2, '0')}`;
    }

    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    throttle(func, limit) {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }
}

// Initialize app when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.app = new HocTuVungApp();
});

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = HocTuVungApp;
}
