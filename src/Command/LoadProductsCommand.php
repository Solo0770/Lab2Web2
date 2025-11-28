<?php

namespace App\Command;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:load-products',
)]
class LoadProductsCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $existingProducts = $this->entityManager->getRepository(Product::class)->findAll();
        foreach ($existingProducts as $product) {
            $this->entityManager->remove($product);
        }
        $this->entityManager->flush();

        $products = [
            ['name' => 'Ноутбук Lenovo IdeaPad', 'description' => 'Потужний ноутбук для роботи та навчання', 'price' => 25999, 'category' => 'Електроніка'],
            ['name' => 'Смартфон Samsung Galaxy S23', 'description' => 'Флагманський смартфон з чудовою камерою', 'price' => 32999, 'category' => 'Електроніка'],
            ['name' => 'Навушники Sony WH-1000XM5', 'description' => 'Бездротові навушники з шумозаглушенням', 'price' => 12999, 'category' => 'Електроніка'],
            ['name' => 'Клавіатура Logitech MX Keys', 'description' => 'Механічна клавіатура для професіоналів', 'price' => 4599, 'category' => 'Електроніка'],
            ['name' => 'Монітор Dell 27"', 'description' => '4K монітор для роботи та розваг', 'price' => 15999, 'category' => 'Електроніка'],
            ['name' => 'Планшет iPad Air', 'description' => 'Потужний планшет для творчості та роботи', 'price' => 24999, 'category' => 'Електроніка'],
            ['name' => 'Миша бездротова Logitech MX Master', 'description' => 'Ергономічна миша для продуктивної роботи', 'price' => 3499, 'category' => 'Електроніка'],
            
            ['name' => 'Роман "1984"', 'description' => 'Джордж Орвелл - класика антиутопії', 'price' => 299, 'category' => 'Книги'],
            ['name' => 'Детектив "Шерлок Холмс"', 'description' => 'Артур Конан Дойл - збірка оповідань', 'price' => 399, 'category' => 'Книги'],
            ['name' => 'Фантастика "Дюна"', 'description' => 'Френк Герберт - епічна космічна сага', 'price' => 599, 'category' => 'Книги'],
            ['name' => 'Біографія "Стів Джобс"', 'description' => 'Волтер Айзексон - історія генія Apple', 'price' => 699, 'category' => 'Книги'],
            
            ['name' => 'Стіл офісний IKEA', 'description' => 'Зручний стіл для роботи вдома', 'price' => 3999, 'category' => 'Меблі'],
            ['name' => 'Крісло ергономічне', 'description' => 'Комфортне крісло для тривалої роботи', 'price' => 8999, 'category' => 'Меблі'],
            ['name' => 'Шафа для одягу', 'description' => 'Просторна шафа з дзеркалом', 'price' => 12999, 'category' => 'Меблі'],
            ['name' => 'Диван-кровать', 'description' => 'Зручний диван що перетворюється на ліжко', 'price' => 18999, 'category' => 'Меблі'],
            
            ['name' => 'Консультація програміста', 'description' => 'Допомога з розробкою веб-додатків', 'price' => 500, 'category' => 'Послуги'],
            ['name' => 'Дизайн логотипу', 'description' => 'Створення унікального логотипу для вашого бренду', 'price' => 1500, 'category' => 'Послуги'],
            ['name' => 'SEO оптимізація', 'description' => 'Просування сайту в пошукових системах', 'price' => 3000, 'category' => 'Послуги'],
            ['name' => 'Ремонт комп\'ютерів', 'description' => 'Діагностика та ремонт ПК та ноутбуків', 'price' => 300, 'category' => 'Послуги'],
            ['name' => 'Фотосесія', 'description' => 'Професійна фотосесія для особистих або бізнес цілей', 'price' => 2500, 'category' => 'Послуги'],
        ];

        foreach ($products as $productData) {
            $product = new Product();
            $product->setName($productData['name']);
            $product->setDescription($productData['description']);
            $product->setPrice($productData['price']);
            $product->setCategory($productData['category']);
            
            $this->entityManager->persist($product);
        }

        $this->entityManager->flush();

        $io->success(sprintf('Успішно завантажено %d товарів!', count($products)));

        return Command::SUCCESS;
    }
}

