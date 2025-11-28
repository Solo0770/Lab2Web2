<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    #[Route('/', name: 'product_list')]
    public function list(Request $request, ProductRepository $productRepository): Response
    {
        $categoryFilter = $request->query->get('category');
        $search = $request->query->get('search');
        $sortBy = $request->query->get('sort', 'name');
        $order = $request->query->get('order', 'ASC');

        if ($search || $categoryFilter) {
            $products = $productRepository->searchByCategoryAndName($categoryFilter, $search);
            
            if ($sortBy === 'price') {
                usort($products, function($a, $b) use ($order) {
                    $result = $a->getPrice() <=> $b->getPrice();
                    return $order === 'DESC' ? -$result : $result;
                });
            } elseif ($sortBy === 'name') {
                usort($products, function($a, $b) use ($order) {
                    $result = strcmp($a->getName(), $b->getName());
                    return $order === 'DESC' ? -$result : $result;
                });
            }
        } else {
            $products = $productRepository->findAllSorted($sortBy, $order);
        }

        $categories = $productRepository->findAllCategories();

        return $this->render('product/list.html.twig', [
            'products' => $products,
            'categories' => $categories,
            'currentCategory' => $categoryFilter,
            'currentSearch' => $search,
            'currentSort' => $sortBy,
            'currentOrder' => $order,
        ]);
    }
}

