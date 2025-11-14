document.addEventListener('DOMContentLoaded', function() {
    const colorStops = [
        [0, "rgb(84, 94, 109)"],
        [0.2, "rgb(111, 122, 137)"],
        [0.4, "rgb(153, 156, 168)"],
        [0.6, "rgb(195, 200, 219)"],
        [0.9, "rgb(74, 73, 83)"],
        [1, "rgb(93, 93, 93)"]
    ];

    const buttons = document.querySelectorAll("[data-shiny-button]");
    
    // Only initialize if we have buttons with the data-shiny-button attribute
    if (buttons.length > 0) {
        const createShinyButtons = (...buttons) => {
            const shines = buttons.map(button => {
                const canvas = button.querySelector("canvas");
                if (!canvas) return null;
                
                const ctx = canvas.getContext("2d");
                if (!ctx) return null;

                const { width, height } = button.getBoundingClientRect();
                let w = (canvas.width = width);
                let h = (canvas.height = height);

                return (x, y, width, height, i) => {
                    try {
                        const xRatio = width / x || 0;
                        const yRatio = height / y || 0;
                        const diff = i + 1;
                        const gradient = ctx.createLinearGradient(
                            yRatio * (w / 2) / 8 * -diff * 2,
                            xRatio * (w / 2) / 8 - diff * 2,
                            xRatio * (w / 2),
                            yRatio * h / (diff / 2)
                        );

                        colorStops.forEach(([stop, color]) => {
                            gradient.addColorStop(stop, color);
                        });

                        ctx.fillStyle = gradient;
                        ctx.fillRect(0, 0, w, h);
                    } catch (e) {
                        console.error('Error in shiny button effect:', e);
                    }
                };
            }).filter(Boolean); // Remove any null entries

            if (shines.length === 0) return;

            const onMouseMove = ({ clientX, clientY }) => {
                const innerWidth = window.innerWidth;
                const innerHeight = window.innerHeight;
                
                shines.forEach((shine, i) => {
                    if (typeof shine === 'function') {
                        requestAnimationFrame(() =>
                            shine(clientX, clientY, innerWidth, innerHeight, i)
                        );
                    }
                });
            };

            // Initialize with center position
            const initialX = window.innerWidth / 2;
            const initialY = window.innerHeight / 2;
            shines.forEach((shine, i) => {
                if (typeof shine === 'function') {
                    shine(initialX, initialY, window.innerWidth, window.innerHeight, i);
                }
            });

            // Add event listener
            document.addEventListener("mousemove", onMouseMove);

            // Cleanup function
            return () => {
                document.removeEventListener("mousemove", onMouseMove);
            };
        };

        // Initialize the shiny buttons
        const cleanup = createShinyButtons(...buttons);
        
        // Clean up on page unload to prevent memory leaks
        if (typeof cleanup === 'function') {
            window.addEventListener('beforeunload', cleanup);
        }
    }
});
