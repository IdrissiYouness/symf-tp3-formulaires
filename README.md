
# TP3 - Symfony Forms

## Overview
Implementation of a product order form using Symfony Forms Component and Bootstrap 5.

## Technologies
- Symfony 7.x, PHP 8.x, Twig, Bootstrap 5.3.2


### Project Structure
```
src/
├── Controller/
│   └── ProductController.php      # Handles /orderproduct route
└── Form/
    └── OrderType.php              # Custom form type definition

templates/
├── base.html.twig                 # Base layout with Bootstrap
└── product/
    └── index.html.twig            # Product page with order form

config/packages/
└── twig.yaml                      # Form theme configuration

assets/styles/
└── app.css                        # Custom styling
```

## Implementation


### Form Type (`OrderType.php`)
- Quantity field (**IntegerType**, min: 1, max: 10)
- Color selection (**ChoiceType** with 3 options)
- Submit button

```php
class OrderType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add("quantity", IntegerType::class, [
                "label" => "Quantity",
                "attr" => ["min" => 1, "max" => 10, "class" => "form-field-small"],
                "data" => 1,
            ])
            ->add("color", ChoiceType::class, [
                "label" => "Select Color",
                "choices" => [
                    "Matte Black" => "black",
                    "Pearl White" => "white",
                    "Silver" => "silver",
                ],
                "attr" => ["class" => "form-field-small"],
            ])
            ->add("submit", SubmitType::class, [
                "label" => "Add to Cart",
            ]);
    }
}
```

### Controller (`ProductController.php`)
- Route: `/orderproduct`
- Creates and renders form (send it to )

### Styling
- Bootstrap 5 form theme configured globally (`/config/packages/twig.yaml`)
- Custom CSS classes for field sizing (`/assets/styles/app.css`) to keep form rendering clean

## Running

```bash
git clone <repository-url>

cd symf-tp3-formulaires

docker compose up -d --build

docker compose exec php composer install

http://localhost/orderproduct
```

## Dev notes
 - this project use a custom `compose.yaml` with named containers and modified internal network for learning purposes (based on [professor's template](https://github.com/issamkhadiri1989/empty_symfony_project)) , so consider re-modify it based on your dev or prod mode.
 - ..
