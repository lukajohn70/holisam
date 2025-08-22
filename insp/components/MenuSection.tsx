import React from 'react';
import { Card, CardContent } from './ui/card';
import { Button } from './ui/button';
import { Badge } from './ui/badge';
import { ArrowRight, Utensils, Cake, Coffee } from 'lucide-react';
import { ImageWithFallback } from './figma/ImageWithFallback';
import { MENU_CATEGORIES } from './data/constants';

const MenuSection = () => {
  const menuCategories = [
    {
      title: 'Local Dishes',
      description: 'Authentic Nigerian cuisine prepared with traditional recipes and fresh ingredients',
      icon: Utensils,
      image: 'https://images.unsplash.com/photo-1664993101841-036f189719b6?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxqb2xsb2YlMjByaWNlJTIwbmlnZXJpYW4lMjBmb29kfGVufDF8fHx8MTc1NTYzODg5M3ww&ixlib=rb-4.1.0&q=80&w=1080',
      items: MENU_CATEGORIES.localDishes,
      color: 'primary',
      href: '#local-dishes'
    },
    {
      title: 'Bakery',
      description: 'Fresh baked goods, custom cakes, and delicious pastries made daily',
      icon: Cake,
      image: 'https://images.unsplash.com/photo-1727921317281-c83cc0d5b9d0?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxhZnJpY2FuJTIwY2FrZSUyMGJpcnRoZGF5JTIwY2VsZWJyYXRpb258ZW58MXx8fHwxNzU1NzAwMzAxfDA&ixlib=rb-4.1.0&q=80&w=1080',
      items: MENU_CATEGORIES.bakery,
      color: 'secondary',
      href: '#bakery'
    },
    {
      title: 'Drinks',
      description: 'Refreshing beverages including traditional and modern favorites',
      icon: Coffee,
      image: 'https://images.unsplash.com/photo-1699800378529-77a4875f9f63?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHN0cmFkaXRpb25hbCUyMGFmcmljYW4lMjBkcmlua3MlMjB6b2JvfGVufDF8fHx8MTc1NTcwMDMwMXww&ixlib=rb-4.1.0&q=80&w=1080',
      items: MENU_CATEGORIES.drinks,
      color: 'tertiary',
      href: '#drinks'
    }
  ];

  return (
    <section id="menu" className="py-16 lg:py-24">
      <div className="container mx-auto px-4">
        {/* Header */}
        <div className="text-center mb-16">
          <div className="inline-flex items-center gap-2 bg-primary/10 text-primary px-4 py-2 rounded-full mb-6">
            <Utensils className="w-4 h-4" />
            <span className="text-sm font-medium">Our Menu</span>
          </div>
          <h2 className="text-3xl lg:text-4xl font-bold mb-4">
            Discover Our <span className="text-primary">Delicious</span> Menu
          </h2>
          <p className="text-lg text-muted-foreground max-w-2xl mx-auto">
            From traditional Nigerian dishes to fresh bakery items and refreshing drinks, we have something for everyone
          </p>
        </div>

        {/* Menu Categories */}
        <div className="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">
          {menuCategories.map((category, index) => (
            <Card key={index} className="group hover:shadow-xl transition-all duration-300 border-none overflow-hidden">
              <div className="relative h-48 overflow-hidden">
                <ImageWithFallback
                  src={category.image}
                  alt={category.title}
                  className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                />
                <div className="absolute inset-0 bg-black/40 group-hover:bg-black/50 transition-colors" />
                <div className="absolute top-4 left-4">
                  <Badge className={`bg-${category.color} text-${category.color}-foreground`}>
                    <category.icon className="w-3 h-3 mr-1" />
                    {category.title}
                  </Badge>
                </div>
              </div>
              
              <CardContent className="p-6">
                <h3 className="text-xl font-bold mb-2">{category.title}</h3>
                <p className="text-muted-foreground mb-4">{category.description}</p>
                
                {/* Sample Items */}
                <div className="space-y-2 mb-6">
                  {category.items.slice(0, 2).map((item, itemIndex) => (
                    <div key={itemIndex} className="flex justify-between items-center">
                      <span className="text-sm font-medium">{item.name}</span>
                      <span className="text-sm text-primary font-semibold">{item.price}</span>
                    </div>
                  ))}
                  <p className="text-xs text-muted-foreground">+{category.items.length - 2} more items</p>
                </div>
                
                <Button 
                  variant="outline" 
                  className="w-full group-hover:bg-primary group-hover:text-primary-foreground transition-colors"
                  onClick={() => document.querySelector(category.href)?.scrollIntoView({ behavior: 'smooth' })}
                >
                  View Full Menu
                  <ArrowRight className="w-4 h-4 ml-2" />
                </Button>
              </CardContent>
            </Card>
          ))}
        </div>

        {/* CTA */}
        <div className="text-center">
          <Button size="lg" className="bg-gradient-to-r from-primary via-secondary to-tertiary hover:opacity-90 text-white px-8">
            Place Your Order Now
          </Button>
        </div>
      </div>
    </section>
  );
};

export default MenuSection;