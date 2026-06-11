import { Metadata } from "next";
import { notFound } from "next/navigation";
import Hero from "@/components/common/hero";
import BlogSection from "@/components/blog/blog-section";
import { ImageType } from "@/types/common";

interface BlogSection {
    title: string;
    description: string;
    image: ImageType;
}

interface BlogData {
    slug: string;
    meta: {
        title: string;
        description: string;
        keywords: string[];
    };
    hero: {
        backgroundImage: ImageType;
        title: string;
        description: string;
    };
    sections: BlogSection[];
}

// ✅ CHANGED: Fetch from Laravel API instead of JSON files
async function getBlogData(slug: string): Promise<BlogData | null> {
    try {
        const API_URL = process.env.NEXT_PUBLIC_API_URL || 'http://127.0.0.1:8000';
        const response = await fetch(`${API_URL}/api/blog/${slug}`, {
            cache: 'no-store',
        });
        
        if (!response.ok) {
            console.error('API response not OK:', response.status);
            return null;
        }
        
        const result = await response.json();
        
        // Handle different response structures
        let heroData, sectionsData;
        
        if (result.hero && result.sections) {
            // Detailed blog format (from blogs + blog_lists)
            heroData = result.hero;
            sectionsData = result.sections;
        } else if (result.hero && !result.sections) {
            // Simple blog format
            heroData = result.hero;
            sectionsData = result.sections || [{
                title: heroData.title,
                description: heroData.description,
                image: heroData.backgroundImage
            }];
        } else {
            // Fallback for any other format
            return null;
        }
        
        return {
            slug: slug,
            meta: {
                title: heroData.title || 'Blog Post',
                description: heroData.description || '',
                keywords: [heroData.title || '', 'blog', 'frozen creamery'],
            },
            hero: {
                backgroundImage: {
                    src: heroData.backgroundImage?.src || heroData.backgroundImage || '/images/default-hero.jpg',
                    alt: heroData.backgroundImage?.alt || heroData.title || 'Blog hero',
                },
                title: heroData.title,
                description: heroData.description,
            },
            sections: sectionsData.map((section: any) => ({
                title: section.title,
                description: section.description,
                image: {
                    src: section.image?.src || section.image || '/images/default.jpg',
                    alt: section.image?.alt || section.title,
                },
            })),
        };
    } catch (error) {
        console.error('Error fetching blog:', error);
        return null;
    }
}

export async function generateMetadata({ params }: { params: Promise<{ article: string }> }): Promise<Metadata> {
    const { article } = await params;
    const data = await getBlogData(article);

    if (!data) {
        return {
            title: 'Blog Not Found',
        };
    }

    return {
        title: data.meta.title,
        description: data.meta.description,
        keywords: data.meta.keywords,
        openGraph: {
            title: data.meta.title,
            description: data.meta.description,
            images: [data.hero.backgroundImage.src],
            type: 'article',
        },
        twitter: {
            card: 'summary_large_image',
            title: data.meta.title,
            description: data.meta.description,
            images: [data.hero.backgroundImage.src],
        },
    };
}

export default async function BlogPage({ params }: { params: Promise<{ article: string }> }) {
    const { article } = await params;
    const data = await getBlogData(article);

    if (!data) {
        notFound();
    }

    return (
        <main className="relative w-full overflow-x-hidden">
            <Hero
                backgroundImage={data.hero.backgroundImage}
                title={data.hero.title}
                description={data.hero.description}
                overlayColor="#65124366"
            />

            <article>
                {data.sections.map((section, index) => (
                    <BlogSection
                        key={index}
                        title={section.title}
                        description={section.description}
                        image={section.image}
                        index={index}
                    />
                ))}
            </article>
        </main>
    );
}