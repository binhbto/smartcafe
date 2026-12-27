tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                    colors: {
                        coffee: {
                            50: '#FDFBF7',   // Kem sữa nhạt (Nền chính)
                            100: '#F7F1E5',  // Kem sữa ấm
                            200: '#EADBC8',  // Latte nhạt
                            300: '#DAC0A3',  // Caramel sáng
                            400: '#BC8A5F',  // Caramel đậm
                            500: '#9C6644',  // Nâu rang vừa
                            600: '#7F5539',  // Nâu đậm
                            700: '#583101',  // Espresso
                            800: '#3D210B',  // Espresso đậm đặc
                            900: '#241205',  // Hạt cà phê rang cháy
                        },
                        gold: {
                            400: '#D4AF37',
                            500: '#C59B27',
                            600: '#A67C1E',
                        }
                    },
                    boxShadow: {
                        'warm': '0 20px 40px -15px rgba(61, 33, 11, 0.12)',
                        'inner-warm': 'inset 0 2px 4px 0 rgba(61, 33, 11, 0.06)',
                    }
                }
            }
        }

function updateClock() {
    const clock = document.getElementById('live-clock');
    if (clock) clock.textContent = new Date().toLocaleTimeString('vi-VN');
}
document.addEventListener('DOMContentLoaded', () => {
    updateClock();
    setInterval(updateClock, 1000);
});
function togglePasswordVisibility() {
    const input = document.getElementById('password');
    const button = document.getElementById('toggle-password');
    const reveal = input.type === 'password';
    input.type = reveal ? 'text' : 'password';
    button.textContent = reveal ? 'Ẩn' : 'Hiện';
}
