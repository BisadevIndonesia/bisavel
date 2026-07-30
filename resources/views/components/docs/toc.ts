export function toc(initialId: string = '') {
    return {
        activeId: initialId,

        init() {
            const headings = document.querySelectorAll(
                'article h1, article h2, article h3'
            );

            if (headings.length === 0) return;

            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            this.activeId = (entry.target as HTMLElement).id;
                        }
                    });
                },
                {
                    rootMargin: '-80px 0px -70% 0px',
                }
            );

            headings.forEach((heading) => {
                observer.observe(heading);
            });
        },
    };
}