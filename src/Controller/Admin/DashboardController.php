<?php

namespace App\Controller\Admin;

use App\Entity\Event;
use App\Entity\ForumReport;
use App\Entity\Member;
use App\Entity\Sponsor;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        return $this->render('admin/index.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('<a href="/" class="text-decoration-none text-reset">Sacretech</a>')
            ->disableUrlSignatures();
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        yield MenuItem::linkToCrud('Member', 'fas fa-list', Member::class);
        yield MenuItem::linkToCrud('Event', 'fas fa-calendar', Event::class);
        yield MenuItem::linkToCrud('Sponsor', 'fas fa-hand-holding-usd', Sponsor::class);
        yield MenuItem::section('Modération');
        yield MenuItem::linkToCrud('Signalements', 'fas fa-flag', ForumReport::class);
    }
}
