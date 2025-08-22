import React from 'react';
import { Card, CardContent } from './ui/card';
import { Heart, Users, Award, Clock } from 'lucide-react';
import { ImageWithFallback } from './figma/ImageWithFallback';

const AboutSection = () => {
  const values = [
    {
      icon: Heart,
      title: 'Made with Love',
      description: 'Every dish is prepared with passion and care, using traditional recipes passed down through generations.'
    },
    {
      icon: Users,
      title: 'Community First',
      description: 'We serve all classes of people - students, professionals, families, and children with equal warmth and respect.'
    },
    {
      icon: Award,
      title: 'Quality Assured',
      description: 'We use only the freshest ingredients sourced locally to ensure authentic flavors in every bite.'
    },
    {
      icon: Clock,
      title: 'Always Fresh',
      description: 'Our food is prepared daily with no compromises on freshness, taste, or quality.'
    }
  ];

  return (
    <section id="about" className="py-16 lg:py-24 bg-muted/30">
      <div className="container mx-auto px-4">
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
          {/* Content */}
          <div>
            <div className="inline-flex items-center gap-2 bg-primary/10 text-primary px-4 py-2 rounded-full mb-6">
              <Heart className="w-4 h-4" />
              <span className="text-sm font-medium">Our Story</span>
            </div>
            
            <h2 className="text-3xl lg:text-4xl font-bold mb-6 text-foreground">
              Welcome to <span className="text-primary">Holisam's</span> Food Haven
            </h2>
            
            <p className="text-lg text-muted-foreground mb-6 leading-relaxed">
              Located at the heart of Gumel Junction in Kachia, Kaduna State, Holisam's Food Haven has been serving the community with authentic Nigerian cuisine, fresh bakery items, and refreshing beverages.
            </p>
            
            <p className="text-lg text-muted-foreground mb-8 leading-relaxed">
              Our mission is simple: to bring people together through the universal language of good food. Whether you're a student looking for an affordable meal, a business professional needing a quick lunch, or a family celebrating a special occasion, we have something special for everyone.
            </p>

            {/* Stats */}
            <div className="grid grid-cols-2 gap-6 mb-8">
              <div className="text-center">
                <div className="text-3xl font-bold text-primary mb-2">5+</div>
                <div className="text-sm text-muted-foreground">Years Serving</div>
              </div>
              <div className="text-center">
                <div className="text-3xl font-bold text-primary mb-2">1000+</div>
                <div className="text-sm text-muted-foreground">Happy Customers</div>
              </div>
            </div>
          </div>

          {/* Image */}
          <div className="relative">
            <div className="aspect-square rounded-2xl overflow-hidden">
              <ImageWithFallback
                src="https://images.unsplash.com/photo-1717838206417-c4fe2b9fb043?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyZXN0YXVyYW50JTIwa2l0Y2hlbiUyMGNoZWYlMjBjb29raW5nfGVufDF8fHx8MTc1NTU5NjgwNnww&ixlib=rb-4.1.0&q=80&w=1080"
                alt="Holisam's Food Haven Kitchen"
                className="w-full h-full object-cover"
              />
            </div>
            <div className="absolute -bottom-6 -right-6 bg-white p-6 rounded-xl shadow-lg border max-w-xs">
              <p className="text-sm text-muted-foreground mb-2">Our Promise</p>
              <p className="font-semibold text-foreground">Fresh, Flavorful, Inviting food that brings our community together</p>
            </div>
          </div>
        </div>

        {/* Values */}
        <div className="mt-16">
          <div className="text-center mb-12">
            <h3 className="text-2xl lg:text-3xl font-bold mb-4">Our Values</h3>
            <p className="text-muted-foreground max-w-2xl mx-auto">
              These core values guide everything we do at Holisam's Food Haven
            </p>
          </div>
          
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            {values.map((value, index) => (
              <Card key={index} className="border-none shadow-md hover:shadow-lg transition-shadow">
                <CardContent className="p-6 text-center">
                  <div className="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <value.icon className="w-6 h-6 text-primary" />
                  </div>
                  <h4 className="font-semibold mb-2">{value.title}</h4>
                  <p className="text-sm text-muted-foreground">{value.description}</p>
                </CardContent>
              </Card>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
};

export default AboutSection;